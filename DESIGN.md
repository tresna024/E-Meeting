# E-Meeting — Design System & UI/UX Guidelines

> Version 1.0 · Proposed design direction
> Modern Professional Meeting Room Reservation · White & Blue · Light-first

## 1. Product scope
E-Meeting adalah sistem informasi berbasis web untuk melihat informasi ruang rapat, memeriksa ketersediaan, melihat jadwal, serta mengajukan peminjaman ruang rapat secara efisien. Administrator mengelola jadwal dan memeriksa pengajuan.

- Pengguna/pemohon dan administrator harus login. Pengguna hanya dapat mengakses pemesanan miliknya; administrator mengelola ruangan, pengajuan, dan jadwal resmi.
- Tidak ada registrasi publik pada MVP. Akun dibuat melalui provisioning internal.
- Prioritas: menemukan ruangan, mengetahui ketersediaan berdasarkan tanggal/jam, mengajukan peminjaman, dan memperoleh informasi status yang jelas.
- Ruang rapat, jadwal rapat, dan pengajuan peminjaman adalah entitas berbeda.
- Fitur tambahan seperti notifikasi dan foto hanya diaktifkan bila didukung data dan kebutuhan proyek. Jangan membuat pendaftaran publik.

## 2. Visual direction
Gunakan dua referensi pengguna sebagai inspirasi: hierarki navigasi dari Hireism dan komposisi card, banner biru, kalender, serta whitespace dari dashboard Medcare. Jangan menyalin branding, konten atau ilustrasi spesifik keduanya.

- White-first: latar terang, card putih, aksen biru yang terukur.
- Professional: tipografi jelas, grid rapi, ikon outline konsisten.
- Reservation-first: pencarian waktu dan CTA peminjaman lebih penting daripada dekorasi atau statistik.
- Hindari glassmorphism berlebihan, neon, bayangan berat, gradient pada setiap card, dan banner yang mengambil terlalu banyak ruang.
- Proporsi visual indikatif: putih 70%, netral 20%, biru/aksen 10%.

## 3. Design tokens

| Token | Hex | Penggunaan |
|---|---|---|
| Primary | #2563EB | CTA, tautan, navigasi aktif |
| Primary hover | #1D4ED8 | Hover/pressed |
| Primary deep | #1E40AF | Banner, aksen gelap |
| Primary soft | #EFF6FF | Selected, info background |
| Canvas | #F5F7FB | Latar halaman |
| Surface | #FFFFFF | Card, navbar, dialog |
| Text primary | #0F172A | Judul, isi |
| Text secondary | #475569 | Deskripsi |
| Text muted | #64748B | Metadata |
| Border | #E2E8F0 | Pemisah, card |
| Input border | #94A3B8 | Batas input yang terlihat |
| Success text / bg | #166534 / #DCFCE7 | Tersedia, disetujui |
| Warning text / bg | #92400E / #FEF3C7 | Menunggu |
| Danger text / bg | #991B1B / #FEE2E2 | Ditolak, konflik |
| Neutral text / bg | #475569 / #F1F5F9 | Tidak tersedia, nonaktif |

Status wajib memiliki teks, bukan warna saja. Biru utama pada putih untuk aksi; putih pada biru utama untuk CTA. Jangan memakai warna status sebagai dekorasi.

```css
:root {
  --primary: #2563eb;
  --primary-hover: #1d4ed8;
  --primary-deep: #1e40af;
  --primary-soft: #eff6ff;
  --canvas: #f5f7fb;
  --surface: #ffffff;
  --text: #0f172a;
  --text-secondary: #475569;
  --muted: #64748b;
  --border: #e2e8f0;
  --input-border: #94a3b8;
  --radius-card: 16px;
  --radius-control: 10px;
  --shadow-card: 0 4px 16px rgba(15,23,42,.05);
}
```

## 4. Typography, spacing & geometry
- Font: Plus Jakarta Sans; fallback Inter, system-ui, sans-serif. Gunakan font lokal jika intranet tidak dapat mengakses CDN.
- Hero title 32–36px/700 (mobile 24–28px); page title 28px/700; section 20px/600; card title 16px/600; body 14–16px/400; metadata 12–13px; KPI 30px/700.
- Body line-height 1.5; gunakan tabular-nums untuk jam dan angka.
- Spacing scale: 4, 8, 12, 16, 20, 24, 32, 40, 48px.
- Card radius 16px; button/input 10px; hero 20px; badge pill.
- Control height minimal 44px; border tipis, shadow lembut.
- Ikon outline 18–24px; satu pustaka ikon konsisten, misalnya Lucide atau pustaka yang telah dipakai.

## 5. Information architecture

### Pengguna (login wajib)
- Login
- Dashboard
- Ruang Rapat: daftar, detail, dan pencarian ketersediaan
- Jadwal Rapat: jadwal resmi yang telah disetujui
- Pemesanan Saya: pengajuan, status, dan alasan penolakan

### Administrator
- Dashboard
- Jadwal Rapat
- Pengajuan Peminjaman (Menunggu, Disetujui, Ditolak)
- Ruang Rapat (pengelolaan master jika termasuk scope)
- Profil/Keluar

Nama menu dapat disesuaikan dengan route dan fitur yang sudah tersedia. Jangan menampilkan navigasi menuju halaman yang belum berfungsi.

## 6. Login layout
Sediakan halaman login terpisah untuk pengguna dan administrator dengan form username dan kata sandi, validasi yang jelas, tombol tampilkan kata sandi bila tersedia, serta tautan berpindah ke jenis login lain. Tidak ada tautan registrasi publik. Setelah login, tampilkan layout pengguna atau sidebar administrator sesuai role.

```text
┌────────────────────────────────────────────────────────────┐
│ E-Meeting                                      Masuk      │
├────────────────────────────────────────────────────────────┤
│ [Username]                                                 │
│ [Kata sandi]                                               │
│ [Masuk]                                                    │
└────────────────────────────────────────────────────────────┘
```

- Pertahankan palet, tipografi, fokus keyboard, dan komponen visual pada panduan ini. Jangan menampilkan pesan bahwa login masih demo bila alur autentikasi sudah aktif.

## 7. Ruang rapat & pencarian ketersediaan
### Room card
- Foto ruangan (jika ada; fallback ikon ruang rapat), nama ruangan, lokasi, kapasitas, fasilitas jika tersedia.
- Status ketersediaan harus mengacu pada interval tanggal dan jam yang dipilih; tampilkan interval tersebut di dekat hasil.
- Tanpa interval, gunakan label 'Cek ketersediaan', bukan klaim 'Tersedia'.
- CTA: 'Lihat Detail' dan 'Ajukan Peminjaman' bila alur mendukung.
- Grid 3 kolom desktop untuk daftar penuh, 2 tablet, 1 mobile.
- Filter tanggal, jam mulai, jam selesai; kapasitas/lokasi opsional jika data tersedia. Tampilkan jumlah hasil, reset filter, dan empty state.

### Detail ruangan
Foto/placeholder, nama, lokasi, kapasitas, fasilitas (jika tersedia), jadwal penggunaan, serta CTA peminjaman. Pertahankan pilihan tanggal/jam saat masuk ke formulir. Tampilkan alasan jika waktu tidak tersedia; sediakan pilihan waktu lain. Jangan menampilkan data pemesan pribadi kepada pengguna yang tidak berwenang.

## 8. Jadwal rapat
- Desktop: kalender bulanan atau mingguan dengan panel agenda tanggal terpilih. Mobile: agenda list sebagai tampilan utama.
- Tombol sebelumnya/berikutnya, Hari Ini, tanggal terpilih jelas; filter ruangan jika tersedia.
- Agenda menampilkan waktu, nama ruangan dan judul rapat; data pemohon hanya untuk administrator. Agenda rahasia cukup ditandai 'Terpakai' sesuai kebijakan organisasi.
- Kalender harus membedakan hari ini, tanggal dipilih dan tanggal yang memiliki agenda menggunakan teks/indikator selain warna.
- Jangan menyamakan jadwal penggunaan ruang dengan status pengajuan. Pengajuan menunggu ditampilkan sebagai jadwal hanya sesuai aturan bisnis yang disepakati.
- Empty state: 'Belum ada jadwal rapat pada tanggal ini.'

## 9. Form peminjaman (pengguna login)
Gunakan form satu halaman, maksimal 760px, atau layout 8:4 dengan ringkasan ruangan. Mobile satu kolom. Hindari modal panjang.

Field inti berdasarkan deskripsi penelitian:
- Data pemesan: nama pemesan; identitas tambahan/unit/kontak mengikuti kebutuhan sistem yang telah ditetapkan.
- Agenda rapat.
- Ruang rapat.
- Tanggal pelaksanaan.
- Jam mulai dan jam selesai.

Urutan: pilih ruangan dan waktu → isi data pemesan dan agenda → periksa ringkasan → kirim pengajuan.
CTA utama: 'Ajukan Peminjaman'. CTA sekunder: 'Kembali'. Label permanen di atas input, tanda wajib yang jelas, pesan validasi di bawah field. Pertahankan input bila terjadi kesalahan.

- Cek jam selesai sesudah jam mulai; tanggal lampau ditangani mengikuti kebijakan peminjaman.
- Cek ketersediaan di server sebelum penyimpanan, bukan hanya di frontend. Bila konflik terjadi, tampilkan pesan dan minta pilihan waktu lain. Jangan menetapkan apakah pengajuan menunggu memblokir waktu tanpa konfirmasi aturan bisnis.
- Prevent double-submit, loading pada tombol, error dan retry yang jelas.
- Konfirmasi setelah pengajuan benar-benar berhasil: 'Pengajuan berhasil dikirim. Status: Menunggu verifikasi administrator.' Jangan menyatakan peminjaman disetujui sebelum keputusan admin.
- Nomor pengajuan dan cek status mandiri hanya jika backend mendukung mekanisme referensi yang aman; jangan menampilkan daftar pengajuan pribadi secara publik.

## 10. Admin dashboard
Sidebar putih 240–256px; topbar 64–72px; grid 12 kolom, gap 20–24px. Menu aktif biru muda dengan teks biru. Konten utama 8 kolom, panel jadwal 4 kolom pada layar lebar. Gunakan full width untuk tabel.

```text
┌──────────────┬──────────────────────────────────────────────┐
│ E-Meeting    │ Dashboard                         Profil    │
│ Dashboard    ├────────────────────────────────┬─────────────┤
│ Jadwal       │ Banner biru: Selamat datang    │ Kalender    │
│ Pengajuan    │ Ringkasan pengelolaan rapat    │ Agenda hari │
│ Ruang Rapat  ├────────────────────────────────┤ ini         │
│              │ Total ruang | Rapat hari ini   │             │
│              │ Menunggu    | Disetujui*       │             │
│              ├────────────────────────────────┴─────────────┤
│              │ Pengajuan terbaru                 Lihat semua│
│ Keluar       │ Pemesan | Ruang | Waktu | Status | Aksi       │
└──────────────┴──────────────────────────────────────────────┘
* Jelaskan periode setiap KPI, misalnya disetujui bulan ini.
```

- KPI hanya dari data nyata, dengan periode yang jelas. Jangan menggunakan angka atau grafik dummy dalam produksi.
- Prioritaskan pengajuan menunggu dan jadwal terdekat; grafik tren opsional jika bermanfaat dan data tersedia.
- Login admin dan pengguna: form ringkas pada card putih dengan aksen biru; jangan mencampurkan halaman login dengan formulir pemesanan.

## 11. Admin workflow
### Pengajuan peminjaman
Tabel: pemesan, agenda, ruangan, tanggal, waktu, status, aksi detail. Filter status, tanggal dan ruangan. Search dan pagination jika diperlukan.
Detail: data pengajuan lengkap yang diizinkan, jadwal ruangan terkait, aksi 'Setujui'/'Tolak' untuk pengajuan yang memenuhi syarat. Konfirmasi keputusan; alasan penolakan hanya jika didukung kebijakan dan backend. Cek konflik ulang sebelum persetujuan; perubahan status wajib melalui otorisasi server.

### Jadwal rapat
Tampilan tabel/kalender, tombol 'Tambah Jadwal', detail, edit, simpan. Field agenda, tanggal, waktu, penyelenggara, ruang rapat. Tampilkan konflik jadwal dengan pesan yang jelas. Jangan membuat duplikasi jadwal saat persetujuan bila mekanisme sinkronisasi sudah ada. Penghapusan tidak diasumsikan sebagai fitur wajib.

### Ruang rapat
Jika pengelolaan master ada, gunakan daftar tabel/card, detail dan form tambah/edit yang sesuai schema. Jangan membuat field, CRUD atau status baru tanpa persetujuan.

## 12. Status system
| Domain | Status | Visual | Arti |
|---|---|---|---|
| Ketersediaan | Tersedia | Hijau | Interval yang dipilih dapat diajukan menurut aturan server |
| Ketersediaan | Tidak tersedia | Abu-abu + ikon | Interval tidak dapat digunakan |
| Ketersediaan | Belum diperiksa | Netral | Tanggal/jam belum lengkap atau belum diperiksa |
| Pengajuan | Menunggu | Amber + clock | Menunggu keputusan admin |
| Pengajuan | Disetujui | Hijau + check | Admin telah menyetujui |
| Pengajuan | Ditolak | Merah + x | Admin menolak |

Jangan menggunakan 'Tersedia' sebagai sinonim 'Disetujui'. Jangan menambah status pemesanan lain tanpa kebutuhan yang terverifikasi.

## 13. Component library
- PublicNavbar, AdminSidebar, AdminTopbar, PageHeader, HeroBanner.
- AvailabilitySearch, RoomCard, RoomDetail, Calendar, AgendaList.
- BookingForm, BookingSummary, BookingSuccess, BookingStatusBadge, AvailabilityBadge.
- StatCard, BookingTable, ScheduleTable, FilterBar, Pagination.
- Button (primary, secondary, ghost, danger), Input, Select, DatePicker, TimeInput, Dialog, Toast, EmptyState, Skeleton, ErrorState.

Gunakan komponen reusable sesuai stack yang tersedia. Card dengan satu tujuan utama; tautan dan tombol tidak nested. Primary button biru solid; secondary outline; danger khusus keputusan berisiko. Tabel: header netral, row hover lembut, aksi jelas. Dialog untuk konfirmasi singkat, bukan form panjang.

## 14. Responsive & accessibility
- Mobile <640px: satu kolom, navbar menu ringkas, kontrol full width bila perlu, jadwal berupa daftar, sidebar admin drawer.
- Tablet 640–1023px: dua kolom jika muat; panel samping turun.
- Desktop >=1024px: grid fleksibel; sidebar admin tetap jika ruang cukup.
- Uji lebar 360, 390, 768, 1024, 1440px. Tidak ada overflow halaman; tabel admin boleh scroll dalam container atau berubah menjadi daftar ringkas.
- Target WCAG 2.2 AA: kontras teks biasa 4.5:1, kontrol dan fokus jelas, keyboard navigation, label form, alt text, dialog focus management, status screen-reader.
- Target sentuh 44px; animasi 150–200ms, hormati prefers-reduced-motion. Jangan mengandalkan hover untuk akses fitur.
- Light mode adalah prioritas; dark mode bukan kebutuhan wajib.

## 15. UX writing & privacy
Bahasa Indonesia profesional, singkat, konsisten. Gunakan 'Ruang Rapat', 'Jadwal Rapat', 'Ajukan Peminjaman', 'Menunggu', 'Disetujui', 'Ditolak'. Hindari campuran Booking/Reserve/Peminjaman pada label.
Tanggal contoh: 4 Desember 2026; waktu 09.00–10.00. Gunakan timezone aplikasi yang disepakati; jangan mengasumsikan timezone server. Batasi data pribadi pemesan, kontak, atau agenda sensitif kepada role yang berwenang. Jika ada pelacakan, gunakan mekanisme akses yang aman dan batasi informasi.

## 16. Implementation guardrails (untuk AI coding assistant)
1. Baca DESIGN.md dan PRD.md serta audit struktur proyek sebelum mengubah kode.
2. Gunakan framework, routing, model, schema, komponen, dan mekanisme yang sudah ada.
3. Pertahankan autentikasi dan otorisasi berbasis role; jangan menambah registrasi publik.
4. Gunakan data nyata; placeholder hanya untuk development dan harus ditandai.
5. Implementasikan loading, empty, error, success dan disabled state; pastikan aksi tidak palsu.
6. Perubahan jadwal resmi harus melalui validasi konflik dan transaksi.
7. Prioritas pengerjaan: autentikasi → daftar/detail ruang dan ketersediaan → pengajuan dan status → admin approval/jadwal → responsive dan QA.
8. Jangan mengklaim fitur atau desain telah diuji sebelum pengujian nyata.

## 17. Acceptance checklist
- [ ] Dominasi putih/biru konsisten; branding tidak menyalin referensi.
- [ ] Pengguna login dapat menemukan ruangan dan memeriksa ketersediaan berdasarkan waktu.
- [ ] Pengguna login dapat mengajukan peminjaman; registrasi publik tidak tersedia.
- [ ] Form menampilkan validasi, konflik waktu dan hasil pengajuan yang benar.
- [ ] Admin dapat melihat jadwal dan menilai pengajuan sesuai hak akses.
- [ ] Tiga status pengajuan tampil konsisten dan berbeda dari ketersediaan.
- [ ] Kalender, form, card dan tabel dapat digunakan pada mobile/desktop.
- [ ] Data pribadi tidak bocor ke halaman publik.
- [ ] Semua aksi terhubung ke mekanisme yang benar; tidak ada regresi.

## 18. Decisions & open questions
Pedoman visual, sidebar admin, grid, dan font adalah usulan desain berdasarkan referensi. Aturan login, provisioning internal, dan jadwal resmi mengikuti baseline PRD. Jam operasional, buffer, dan kebijakan jadwal mandiri admin masih terbuka; jangan menambah batasan atau jadwal mandiri tanpa keputusan produk. Dokumen ini bukan bukti bahwa website telah diuji.
