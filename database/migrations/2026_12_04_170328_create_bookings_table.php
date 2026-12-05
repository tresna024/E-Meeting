<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code', 30)->unique();

            // Relasi pengguna yang melakukan pemesanan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Relasi ruangan yang dipesan
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            // Informasi pemesanan
            $table->string('requester_name', 100);
            $table->string('meeting_name', 200);

            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time');

            // Status pemesanan
            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            // Informasi verifikasi administrator
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();

            // Index untuk pemeriksaan bentrokan jadwal
            $table->index([
                'room_id',
                'meeting_date',
                'status',
                'start_time',
                'end_time'
            ], 'bookings_availability_index');

            // Index untuk riwayat pemesanan pengguna
            $table->index([
                'user_id',
                'status'
            ]);

            // Index untuk dashboard administrator
            $table->index([
                'status',
                'created_at'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
