<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class MeetingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_login_authenticates_both_roles_and_rejects_inactive_accounts(): void
    {
        $user = User::factory()->create(['role' => 'user', 'username' => 'requester']);
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'administrator']);
        $inactive = User::factory()->create(['role' => 'user', 'username' => 'inactive', 'is_active' => false]);

        $this->get(route('meeting-ui.login'))
            ->assertOk()
            ->assertSee(route('meeting-ui.login.store'));

        $this->post(route('meeting-ui.login.store'), [
            'username' => $inactive->username,
            'password' => 'password',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post(route('meeting-ui.login.store'), [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect(route('meeting-ui.user.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('meeting-ui.logout'))
            ->assertRedirect(route('meeting-ui.login'));
        $this->assertGuest();

        $this->post(route('meeting-ui.login.store'), [
            'username' => $admin->username,
            'password' => 'password',
        ])->assertRedirect(route('meeting-ui.admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_can_register_and_is_signed_in_with_a_user_role(): void
    {
        $this->get(route('meeting-ui.user.register'))
            ->assertOk()
            ->assertSee('Buat ruang untuk kolaborasi.')
            ->assertSee(route('meeting-ui.login'));

        $this->post(route('meeting-ui.user.register.store'), [
            'name' => 'Ayu Pratama',
            'username' => 'ayu_pratama',
            'email' => 'ayu@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
            'role' => 'admin',
        ])->assertRedirect(route('meeting-ui.user.dashboard'));

        $user = User::query()->where('username', 'ayu_pratama')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('secure-pass-123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_duplicate_accounts_and_unconfirmed_passwords(): void
    {
        User::factory()->create([
            'username' => 'existing-user',
            'email' => 'existing@example.com',
        ]);

        $this->from(route('meeting-ui.user.register'))
            ->post(route('meeting-ui.user.register.store'), [
                'name' => 'Another User',
                'username' => 'existing-user',
                'email' => 'existing@example.com',
                'password' => 'secure-pass-123',
                'password_confirmation' => 'secure-pass-123',
            ])
            ->assertSessionHasErrors(['username', 'email']);

        $this->from(route('meeting-ui.user.register'))
            ->post(route('meeting-ui.user.register.store'), [
                'name' => 'Another User',
                'username' => 'another-user',
                'email' => 'another@example.com',
                'password' => 'secure-pass-123',
                'password_confirmation' => 'different-pass-123',
            ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_roles_and_booking_ownership_are_enforced(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $anotherUser = User::factory()->create(['role' => 'user']);
        $booking = $this->makeBooking($this->makeRoom(), $anotherUser);

        $this->actingAs($user)
            ->get(route('meeting-ui.admin.dashboard'))
            ->assertForbidden();

        $this->get(route('meeting-ui.user.bookings.show', $booking))
            ->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('meeting-ui.user.dashboard'))
            ->assertForbidden();
    }

    public function test_booking_submission_is_persisted_pending_and_idempotent(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $payload = $this->bookingPayload($room, (string) Str::uuid());
        $payload['status'] = Booking::STATUS_APPROVED;
        $payload['reviewed_by'] = 9999;

        $this->actingAs($user)
            ->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('success', 'Pengajuan berhasil dikirim dan berstatus Menunggu.');

        $booking = Booking::query()->firstOrFail();
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->get(route('meeting-ui.user.bookings.show', $booking))
            ->assertOk()
            ->assertSee('window.Swal.fire', false)
            ->assertSee('Pengajuan berhasil dikirim dan berstatus Menunggu.');

        $this->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertRedirect(route('meeting-ui.user.bookings.show', $booking));

        $payload['meeting_name'] = 'Data berbeda dengan token yang sama';
        $this->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertSessionHasErrors('submission_token');

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'user_id' => $user->id,
            'room_id' => $room->id,
            'submission_token' => $payload['submission_token'],
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_pending_bookings_do_not_reserve_the_time_slot(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $this->makeBooking($room, $user, today()->addDays(2)->toDateString(), '09:00', '10:00');
        $payload = $this->bookingPayload($room, (string) Str::uuid());
        $payload['start_time'] = '09:00';
        $payload['end_time'] = '10:00';

        $this->actingAs($user)
            ->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_booking_rejects_invalid_time_and_past_start(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $payload = $this->bookingPayload($room, (string) Str::uuid());
        $payload['end_time'] = $payload['start_time'];

        $this->actingAs($user)
            ->from(route('meeting-ui.user.bookings.create'))
            ->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertSessionHasErrors('end_time');
        $this->assertDatabaseCount('bookings', 0);

        $payload['meeting_date'] = today()->subDay()->toDateString();
        $payload['end_time'] = '12:00';
        $this->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertSessionHasErrors('meeting_date');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_approval_creates_one_schedule_and_rejects_overlaps(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $date = today()->addDays(2)->toDateString();
        $existing = $this->makeBooking($room, $user, $date, '09:00', '11:00', Booking::STATUS_APPROVED);
        Schedule::query()->create(['booking_id' => $existing->id]);
        $conflicting = $this->makeBooking($room, $user, $date, '10:00', '12:00');
        $adjacent = $this->makeBooking($room, $user, $date, '11:00', '12:00');
        $this->assertNull(app(BookingService::class)->conflictingBooking($room->id, $date, '11:00', '12:00'));

        $this->actingAs($admin)
            ->post(route('meeting-ui.admin.bookings.approve', $conflicting))
            ->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $conflicting->id, 'status' => Booking::STATUS_PENDING]);
        $this->assertDatabaseMissing('schedules', ['booking_id' => $conflicting->id]);

        $this->post(route('meeting-ui.admin.bookings.approve', $adjacent))
            ->assertRedirect(route('meeting-ui.admin.bookings.show', $adjacent))
            ->assertSessionHas('success', 'Pengajuan disetujui dan jadwal resmi berhasil dibuat.');
        $this->get(route('meeting-ui.admin.bookings.show', $adjacent))
            ->assertOk()
            ->assertSee('window.Swal.fire', false)
            ->assertSee('Pengajuan disetujui dan jadwal resmi berhasil dibuat.');
        $this->assertDatabaseHas('bookings', ['id' => $adjacent->id, 'status' => Booking::STATUS_APPROVED]);
        $this->assertDatabaseHas('schedules', ['booking_id' => $adjacent->id]);
        $this->assertSame(1, Schedule::query()->where('booking_id', $adjacent->id)->count());
    }

    public function test_rejection_records_reviewer_and_reason_without_creating_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $booking = $this->makeBooking($this->makeRoom(), $user);

        $this->actingAs($admin)
            ->post(route('meeting-ui.admin.bookings.reject', $booking), ['admin_note' => 'Ruangan sedang digunakan.'])
            ->assertRedirect(route('meeting-ui.admin.bookings.show', $booking));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_REJECTED,
            'reviewed_by' => $admin->id,
            'admin_note' => 'Ruangan sedang digunakan.',
        ]);
        $this->assertNotNull($booking->fresh()->reviewed_at);
        $this->assertDatabaseMissing('schedules', ['booking_id' => $booking->id]);
    }

    public function test_inactive_rooms_cannot_receive_new_bookings(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom(['is_active' => false]);
        $payload = $this->bookingPayload($room, (string) Str::uuid());

        $this->actingAs($user)
            ->from(route('meeting-ui.user.bookings.create'))
            ->post(route('meeting-ui.user.bookings.store'), $payload)
            ->assertSessionHasErrors('room_id');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_room_availability_uses_only_official_schedules_and_allows_adjacent_times(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $date = today()->addDays(2)->toDateString();
        $approved = $this->makeBooking($room, $user, $date, '09:00', '11:00', Booking::STATUS_APPROVED);
        Schedule::query()->create(['booking_id' => $approved->id]);
        $this->makeBooking($room, $user, $date, '13:00', '14:00');

        $this->actingAs($user)
            ->get(route('meeting-ui.user.rooms.index', [
                'date' => $date,
                'start_time' => '11:00',
                'end_time' => '12:00',
            ]))
            ->assertOk()
            ->assertSee('Tersedia')
            ->assertSee($approved->meeting_name);

        $this->get(route('meeting-ui.user.rooms.index', [
            'date' => $date,
            'start_time' => '10:30',
            'end_time' => '11:30',
        ]))
            ->assertOk()
            ->assertSee('Terpakai');
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create(['role' => 'user', 'username' => 'throttled-user']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('meeting-ui.user.login.store'), [
                'username' => $user->username,
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('meeting-ui.user.login.store'), [
            'username' => $user->username,
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_logout_ends_the_session_and_redirects_to_the_role_login(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->post(route('meeting-ui.logout'))
            ->assertRedirect(route('meeting-ui.login'));

        $this->assertGuest();
    }

    public function test_admin_logout_redirects_to_shared_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('meeting-ui.logout'))
            ->assertRedirect(route('meeting-ui.login'));
        $this->assertGuest();
    }

    public function test_login_form_is_usable_for_both_roles(): void
    {
        $this->get(route('meeting-ui.admin.login'))
            ->assertOk()
            ->assertSee('Username')
            ->assertSee(route('meeting-ui.login.store'));

        $this->get(route('meeting-ui.user.login'))
            ->assertOk()
            ->assertSee(route('meeting-ui.login.store'));
    }

    public function test_admin_cannot_edit_a_schedule_into_an_overlapping_interval(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $date = today()->addDays(3)->toDateString();
        $first = $this->makeBooking($room, $user, $date, '09:00', '10:00', Booking::STATUS_APPROVED);
        Schedule::query()->create(['booking_id' => $first->id]);
        $second = $this->makeBooking($room, $user, $date, '11:00', '12:00', Booking::STATUS_APPROVED);
        Schedule::query()->create(['booking_id' => $second->id]);

        $this->actingAs($admin)
            ->put(route('meeting-ui.admin.schedules.update', $second), [
                'room_id' => $room->id,
                'meeting_name' => $second->meeting_name,
                'meeting_date' => $date,
                'start_time' => '09:30',
                'end_time' => '10:30',
            ])
            ->assertSessionHasErrors('room_id');

        $this->assertDatabaseHas('bookings', [
            'id' => $second->id,
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
        ]);
    }

    public function test_role_dashboards_and_required_workflow_pages_render_from_the_database(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $booking = $this->makeBooking($room, $user);

        $this->actingAs($admin)
            ->get(route('meeting-ui.admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Operasional')
            ->assertSee('Pengajuan Terbaru')
            ->assertSee('No.');
        $this->get(route('meeting-ui.admin.rooms.index'))
            ->assertOk()
            ->assertSee($room->name)
            ->assertSee('No.')
            ->assertSee('aria-current="page">1', false)
            ->assertDontSee('Menampilkan')
            ->assertDontSee('Halaman 1 dari 1');
        $this->get(route('meeting-ui.admin.bookings.index'))->assertOk()->assertSee($booking->booking_code)->assertSee('No.');
        $this->get(route('meeting-ui.admin.schedules.index'))->assertOk()->assertSee('No.');

        $this->actingAs($user)
            ->get(route('meeting-ui.user.dashboard'))
            ->assertOk()
            ->assertSee('Rapat yang lebih terarah')
            ->assertSee('Jelajahi Ruangan')
            ->assertDontSee('id="uiSidebar"', false)
            ->assertSee($booking->meeting_name);
        $this->get(route('meeting-ui.user.rooms.index'))->assertOk()->assertSee($room->name)->assertSee('No.');
        $this->get(route('meeting-ui.user.schedules.index'))->assertOk()->assertSee('No.');
        $this->get(route('meeting-ui.user.bookings.create'))->assertOk()->assertSee('Kirim Pengajuan');
        $this->get(route('meeting-ui.user.bookings.index'))->assertOk()->assertSee($booking->booking_code)->assertSee('No.');
        $this->get(route('meeting-ui.user.bookings.show', $booking))->assertOk()->assertSee($booking->booking_code);
    }

    public function test_schedule_tables_paginate_and_keep_row_numbers_continuous(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $room = $this->makeRoom();
        $date = today()->addDays(2)->toDateString();
        $lastBooking = null;

        for ($index = 0; $index < 16; $index++) {
            $lastBooking = $this->makeBooking($room, $user, $date, '09:00', '10:00', Booking::STATUS_APPROVED);
            Schedule::query()->create(['booking_id' => $lastBooking->id]);
        }

        $this->actingAs($admin)
            ->get(route('meeting-ui.admin.schedules.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('data-label="No.">6', false)
            ->assertSee('aria-current="page">2', false);

        $this->actingAs($user)
            ->get(route('meeting-ui.user.schedules.index', ['page' => 4]))
            ->assertOk()
            ->assertSee('data-label="No.">16', false)
            ->assertSee($lastBooking->meeting_name);

        $this->get(route('meeting-ui.user.rooms.show', [
            'room' => $room,
            'date' => $date,
            'page' => 4,
        ]))
            ->assertOk()
            ->assertSee('data-label="No.">16', false)
            ->assertSee($lastBooking->meeting_name);
    }

    public function test_admin_can_create_update_and_deactivate_rooms(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        Storage::fake('public');
        $this->get(route('meeting-ui.admin.rooms.index'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->post(route('meeting-ui.admin.rooms.store'), [
            'name' => 'Ruang Baru',
            'capacity' => 16,
            'location' => 'Lantai 2',
            'facilities' => 'Wi-Fi',
            'description' => 'Ruang rapat tambahan.',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('ruang-meeting.jpg'),
        ])->assertRedirect(route('meeting-ui.admin.rooms.index'));

        $room = Room::query()->where('name', 'Ruang Baru')->firstOrFail();
        $imagePath = $room->image;
        $this->assertNotEmpty($imagePath);
        Storage::disk('public')->assertExists($imagePath);

        $this->put(route('meeting-ui.admin.rooms.update', $room), [
            'name' => 'Ruang Baru Diperbarui',
            'capacity' => 20,
            'location' => 'Lantai 3',
            'facilities' => 'Wi-Fi, Proyektor',
            'description' => 'Ruang rapat yang diperbarui.',
            'is_active' => '1',
        ])->assertRedirect(route('meeting-ui.admin.rooms.index'));

        $this->patch(route('meeting-ui.admin.rooms.deactivate', $room))
            ->assertRedirect(route('meeting-ui.admin.rooms.index'));
        $this->assertSame($imagePath, $room->fresh()->image);
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'name' => 'Ruang Baru Diperbarui', 'is_active' => false]);
    }

    private function makeRoom(array $attributes = []): Room
    {
        return Room::query()->create(array_merge([
            'name' => 'Ruang Uji '.Str::random(5),
            'capacity' => 12,
            'is_active' => true,
        ], $attributes));
    }

    private function makeBooking(
        Room $room,
        User $user,
        ?string $date = null,
        string $start = '09:00',
        string $end = '10:00',
        string $status = Booking::STATUS_PENDING
    ): Booking {
        return Booking::query()->forceCreate([
            'booking_code' => 'EM-'.Str::upper(Str::random(12)),
            'user_id' => $user->id,
            'room_id' => $room->id,
            'requester_name' => $user->name,
            'meeting_name' => 'Rapat Uji '.Str::random(4),
            'meeting_date' => $date ?? today()->addDays(2)->toDateString(),
            'start_time' => $start.':00',
            'end_time' => $end.':00',
            'status' => $status,
        ]);
    }

    private function bookingPayload(Room $room, string $submissionToken): array
    {
        return [
            'submission_token' => $submissionToken,
            'room_id' => $room->id,
            'requester_name' => 'Pemohon Uji',
            'meeting_name' => 'Rapat Validasi',
            'meeting_date' => today()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:30',
        ];
    }
}
