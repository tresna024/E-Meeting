# DESIGN SYSTEM — CALENDAR / JADWAL PEMESANAN RUANG RAPAT

> **Jenis dokumen:** Aturan desain khusus halaman **Calendar / Kalender Rapat**, melengkapi `design.md` utama.
> **Prioritas aturan:** `design.md` tetap menjadi **single source of truth** untuk warna global, tipografi, sidebar, topbar, spacing, mode tema, dan prinsip arsitektur. Dokumen ini hanya menambahkan aturan khusus kalender. Apabila ada perbedaan, **ikuti `design.md` untuk elemen global**, dan dokumen ini untuk perilaku kalender.
> **Implementasi:** Laravel Blade + CSS + JavaScript ringan; **frontend saja / data dummy** sampai pengguna meminta integrasi backend. Jangan membuat migration, model, controller, autentikasi, atau API baru hanya untuk mengimplementasikan desain.
> **Inspirasi visual:** Gambar kalender yang diberikan pengguna: kalender bulanan penuh, garis grid sangat tipis, event pastel compact, kontrol bulan dengan chevron, toggle Month/Week/Day, dan tombol `+ Create`. **Adaptasi menjadi kalender pemesanan ruang rapat**, bukan kalender aktivitas pribadi.

---

## 1. Tujuan visual dan pengalaman pengguna

Bangun **calendar scheduling workspace** yang modern, lapang, elegan, profesional, mudah dipindai, dan terasa menyatu dengan dashboard Admin. Tampilan harus seperti perangkat lunak internal enterprise yang matang, bukan kalender HTML polos atau template penuh warna.

- Tampilan utama **Month View** seperti contoh: kalender hampir memenuhi lebar konten, header jelas, day cell luas, kartu jadwal pendek dengan warna pastel yang terkontrol.
- Desain **clean minimal / soft enterprise SaaS**: area dominan putih, garis divider halus, teks tajam, radius terukur, shadow hampir tidak terlihat.
- Aksen utama **emerald**, konsisten dengan `design.md`. **Jangan menyalin aksen ungu contoh** untuk tombol Create; gunakan hijau utama.
- Akses cepat untuk melihat ketersediaan, jadwal pemesanan, rincian pertemuan, dan berpindah tanggal.
- Calendar dapat digunakan oleh Admin dan Petugas melalui layout global yang sama, tetapi aksi mengikuti konteks role yang sudah ada.
- Hindari dekorasi berlebihan: warna kategori mencolok, efek glass berat, kartu mengambang tebal, garis grid gelap, ikon emoji, atau animasi heboh.

---

## 2. Konsistensi dengan `design.md`

**Gunakan token global yang sudah ditentukan, jangan mendefinisikan ulang dengan nilai berbeda:**

| Kegunaan | Token dari `design.md` | Light | Dark |
|---|---|---|---|
| Latar aplikasi | `--color-bg` | `#F7F9F8` | `#101815` |
| Permukaan kalender | `--color-surface` | `#FFFFFF` | `#18231E` |
| Latar header/filter | `--color-surface-soft` | `#F3F7F5` | `#1E2D25` |
| Hover | `--color-surface-hover` | `#EDF5F0` | `#26382D` |
| Aksen tindakan | `--color-primary` | `#27B36A` | `#44C982` |
| Teks utama | `--color-text` | `#172620` | `#ECF3EE` |
| Teks sekunder | `--color-text-secondary` | `#66756F` | `#B2C0B7` |
| Border | `--color-border` | `#E6EDE9` | `#2B3D32` |

- Font: **Inter** atau **Plus Jakarta Sans** yang sudah dipakai di project; fallback `system-ui`.
- Page heading: 26–30px / 700; subheading 12–14px; kontrol kalender 12–14px; label hari 12px; judul event 11–12px (boleh 12–13px pada tampilan lebar).
- Ikuti shell global: **sidebar 250px**, **topbar 76px**, content max-width 1600px, padding desktop 28px 32px 40px, mobile 16px.
- Jangan membuat sidebar, navbar, brand, atau theme toggle baru. Calendar **dimasukkan ke layout Admin/Petugas yang sudah ada**.

---

## 3. Anatomi layout kalender

```text
┌───────────────────────────────────────────────────────────────────────────────┐
│ [Existing sidebar]    [Existing topbar + avatar + theme toggle]            │
│                                                                               │
│    Kalender Rapat                                            [+ Buat Jadwal] │
│    Lihat dan kelola pemesanan ruang rapat secara terorganisir.               │
│                                                                               │
│    [‹] November 2026 [›]   [Hari Ini]       [Bulan] [Minggu] [Hari]         │
│                                                                               │
│    [Semua Ruangan ▾]  [Semua Status ▾]  [Cari agenda / pemohon...]          │
│                                                                               │
│    ┌─────────────────────────────────────────────────────────────────────┐    │
│    │  Sen       Sel       Rab       Kam       Jum       Sab       Min   │    │
│    ├─────────────────────────────────────────────────────────────────────┤    │
│    │  26        27        28        29        30        31         1   │    │
│    │                      [09.00  Rapat IT]                             │    │
│    ├─────────────────────────────────────────────────────────────────────┤    │
│    │   2         3         4         5         6         7         8  │    │
│    │ [Rapat...]            [Review...]           [+2 lainnya]           │    │
│    └─────────────────────────────────────────────────────────────────────┘    │
│    ● Disetujui   ● Pending   ● Ditolak   ● Tidak tersedia                    │
└───────────────────────────────────────────────────────────────────────────────┘
```

**Susunan wajib:**
1. **Page header**: judul `Kalender Rapat`, deskripsi singkat, CTA `+ Buat Jadwal` di kanan (atau `+ Ajukan Pemesanan` bila konteks Petugas).
2. **Calendar toolbar**: navigasi tanggal kiri, aksi `Hari Ini`, toggle `Bulan / Minggu / Hari` kanan.
3. **Filter ringkas opsional** (lebih baik ada untuk aplikasi ruang rapat): Ruangan, Status, pencarian agenda. Hindari kontrol yang terlalu ramai.
4. **Calendar surface**: satu kartu besar bersih berisi weekday header dan grid tanggal, dapat full width.
5. **Legenda status**: ringkas di bawah kalender, gunakan warna lembut.
6. **Modal / side panel detail**: terbuka ketika jadwal diklik, tanpa memindahkan user ke halaman lain untuk sekadar membaca.

Toolbar boleh menjadi satu card atau berada tepat di atas grid; **jangan memecah grid menjadi tujuh kartu terpisah**.

---

## 4. Komponen visual terperinci

### 4.1 Page header
- Heading **Kalender Rapat**, bukan `Calendar` bila bahasa utama aplikasi Indonesia.
- Deskripsi: `Pantau jadwal, status pemesanan, dan ketersediaan ruang rapat.`
- CTA utama: hijau `--color-primary`, putih/teks kontras dari token utama, ikon `plus` outline 16px, radius 10px, tinggi 38–42px.
- Admin dapat memakai label `+ Buat Jadwal`; Petugas memakai `+ Ajukan Pemesanan`. Jika UI demo, tombol membuka modal interaktif dummy.

### 4.2 Toolbar navigasi
- Judul periode `November 2026` dengan berat 650–700, ukuran 17–20px.
- Tombol `chevron-left` dan `chevron-right` 36–40px, ghost/outline, area klik minimal 44px di mobile.
- Tombol `Hari Ini` berkontras halus, mengembalikan tanggal ke hari ini.
- Segmented control `Bulan | Minggu | Hari`: latar surface soft, pilihan aktif putih/elevasi lembut pada light; dark memakai surface yang terbaca, aktif dapat aksen emerald halus.
- Toggle harus **berfungsi**, bukan hanya visual. Judul periode berubah sesuai view.
- Tidak ada warna ungu sebagai primary meskipun screenshot referensi menggunakan ungu.

### 4.3 Header weekday
- Gunakan urutan **Senin → Minggu** agar sesuai kebiasaan kalender kerja Indonesia.
- Label `Sen`, `Sel`, `Rab`, `Kam`, `Jum`, `Sab`, `Min` (mobile boleh `S S R K J S M` bila ada label aksesibel penuh).
- Text muted 12–13px, semi-bold, baris tinggi 42–48px.
- Garis bawah tipis; jangan gunakan header abu-abu tua berlebihan.

### 4.4 Grid Month View
- Grid **7 kolom**, **4–6 baris minggu sesuai bulan** (jangan paksa 5 baris bila bulan membutuhkan 6).
- Garis pemisah 1px menggunakan `--color-border` atau varian transparan.
- Desktop cell min-height **112–138px** agar event nyaman terlihat; boleh 140–160px pada monitor besar.
- Padding sel 8–10px; nomor tanggal di kiri atas, ukuran 12px, tabular nums.
- Tanggal dari bulan lain: opacity teks lebih rendah + background sedikit lebih soft; masih dapat diklik bila navigasi didukung.
- Hari ini: nomor tanggal berupa **lingkaran/pill emerald solid**, teks kontras; jangan mewarnai seluruh cell hijau.
- Tanggal terpilih: latar sangat halus/outline emerald tanpa menenggelamkan event.
- Weekend dapat dibedakan dengan surface subtle saja; hindari blok abu-abu yang mencolok.
- Isi event di satu sel tidak boleh mendorong ukuran grid tak terkendali. Tampilkan **maksimal 2–3 event** sesuai ketinggian, sisanya sebagai `+2 lainnya` yang dapat diklik.

### 4.5 Kartu/event chip
Setiap event ditampilkan seperti kartu pastel kecil pada referensi, dengan informasi utama:

```text
┌──────────────────────────────────────┐
│ Rapat Evaluasi Operasional           │
│ ◷ 09.00–10.30 · Ruang Selat Malaka   │
└──────────────────────────────────────┘
```

- Tinggi otomatis ±38–48px untuk dua baris; border 1px soft; radius 6–8px; padding 5–7px.
- Baris judul **truncate/ellipsis** maksimal satu baris, label jam/ruangan lebih kecil di bawah.
- Jangan tampilkan email, nomor telepon, atau data pribadi sensitif dalam chip.
- Pada hover: border sedikit menguat, transform maksimal `translateY(-1px)` atau tanpa transform, tooltip dengan judul lengkap.
- Event dapat diklik untuk membuka **detail booking**.
- Jangan gunakan hanya warna untuk menyampaikan status; status juga harus tersedia sebagai teks dalam detail, tooltip, atau `aria-label`.

**Warna chip berdasarkan STATUS booking** (bukan random per event):

| Status | Light background | Light border/text | Dark background | Dark text |
|---|---|---|---|---|
| Disetujui | `#E9F8F0` | `#BFE7D0` / `#168A58` | `#1D3B2C` | `#6CDEA0` |
| Pending | `#FFF5DF` | `#F4DFB0` / `#A66B12` | `#45351E` | `#F4C66D` |
| Ditolak | `#FFF0F0` | `#F2D0D0` / `#C34E4E` | `#432727` | `#F28E8E` |
| Tidak tersedia/perbaikan | `#EAF4FB` | `#C7E0F2` / `#3278AC` | `#223747` | `#8ABFE9` |

Catatan: **Ditolak** biasanya tidak memblokir ruang. Secara default dapat ditampilkan di admin saat filter `Semua Status`, tetapi sebaiknya tidak ditampilkan sebagai jadwal aktif untuk petugas pada kalender ketersediaan. Jelaskan perbedaan ini melalui filter/status demo, bukan simulasi logika backend palsu.

### 4.6 Filter dan legenda
- Filter `Ruangan` berisi data dummy seperti **Ruang Selat Malaka, Ruang Nusantara, Ruang Bahari, Ruang Samudera**.
- Filter status `Semua, Disetujui, Pending, Ditolak`.
- Cari agenda / nama pemohon melalui input pencarian yang ringkas.
- Filter mempengaruhi event yang terlihat secara **frontend saja**, tanpa request server.
- Legenda berupa dot 8–10px + teks 12px, tidak menjadi kartu penuh yang memakan ruang.
- Jika tidak ada event sesuai filter, berikan empty state singkat, bukan blank tanpa penjelasan.

---

## 5. Tiga mode tampilan wajib

### Bulan (Month) — default
- Mengikuti grid screenshot sebagai prioritas visual.
- Satu baris per minggu, 7 kolom, kartu event berlapis sederhana.
- Hari ini, tanggal di luar bulan, selected date, dan jumlah event ekstra harus dibedakan dengan jelas.

### Minggu (Week)
- Heading rentang tanggal, misalnya `2–8 November 2026`.
- Gunakan **time grid 07.00–20.00 WIB** dengan 7 kolom hari dan garis jam yang lembut; slot boleh diubah jika kebutuhan instansi berbeda.
- Event ditempatkan sesuai jam mulai–selesai; event overlap ditampilkan berdampingan secara visual bila perlu, **jangan mengklaim konflik backend telah diverifikasi**.
- Header sticky opsional; untuk viewport sempit, time grid dapat digulir horizontal.

### Hari (Day)
- Heading tanggal lengkap, misalnya `Jumat, 6 November 2026`.
- Timeline vertikal 07.00–20.00 WIB dengan penempatan event sesuai jam.
- Event card dapat menampilkan agenda, waktu, ruangan, status, dan pemohon demo dengan lebih leluasa.
- Saat tidak ada jadwal, tampilkan ilustrasi ikon outline kalender + kalimat `Belum ada jadwal pada hari ini`.

**Ketiganya harus menampilkan dataset yang sama**, dengan navigation maju/mundur sesuai unit mode, filter tetap sinkron, dan tombol `Hari Ini` konsisten.

---

## 6. Interaksi frontend (tanpa backend)

**Wajib berfungsi secara demo menggunakan JavaScript:**
1. Tombol sebelumnya/berikutnya untuk bulan, minggu, hari.
2. Tombol `Hari Ini` kembali ke tanggal perangkat.
3. Segmented control `Bulan`, `Minggu`, `Hari` memperbarui view yang benar.
4. Klik tanggal pada Month View dapat memilih tanggal dan membuka Day View atau menampilkan daftar agenda hari tersebut (pilih satu pola, konsisten).
5. Klik event membuka modal/drawer detail (agenda, ruangan, tanggal, waktu, jumlah peserta, status, pemohon contoh).
6. Filter berdasarkan ruangan/status dan pencarian judul agenda memperbarui daftar event secara instan.
7. CTA `+ Buat Jadwal` membuka modal/form **simulasi**. Bila form submit, hanya memperbarui state di browser dan menampilkan toast `Jadwal demo ditambahkan (belum tersimpan ke server)`; **jangan menampilkan klaim berhasil menyimpan ke database**.
8. Tombol close, Escape, backdrop bila sesuai, fokus saat modal, dan return-focus ketika modal ditutup bekerja dengan benar.
9. Jika project sudah punya fungsi booking/approval, **pertahankan** dan sesuaikan UI tanpa mengubah kontrak route/backend.

Untuk demo, boleh gunakan data event sebagai array JS dengan `id`, `title`, `room`, `start`, `end`, `status`, `organizer`, `attendees`, dan `notes`. Simpan tanggal dalam ISO lokal atau format yang jelas zona waktunya; tampilkan dalam **Bahasa Indonesia** dan **WIB (Asia/Jakarta)**. Hindari parser tanggal yang menyebabkan event bergeser sehari karena UTC.

Contoh dataset dummy (untuk *pengujian*, bukan wajib ditampilkan permanen):

```js
const demoMeetings = [
  { id: 1, title: 'Rapat Evaluasi Operasional', room: 'Ruang Selat Malaka', start: '2026-11-06T09:00:00+07:00', end: '2026-11-06T10:30:00+07:00', status: 'approved', organizer: 'Tim Operasional', attendees: 12 },
  { id: 2, title: 'Koordinasi Divisi TI', room: 'Ruang Nusantara', start: '2026-11-06T13:00:00+07:00', end: '2026-11-06T14:00:00+07:00', status: 'pending', organizer: 'Divisi TI', attendees: 8 },
  { id: 3, title: 'Briefing Mingguan', room: 'Ruang Bahari', start: '2026-11-09T08:30:00+07:00', end: '2026-11-09T09:30:00+07:00', status: 'approved', organizer: 'Sekretariat', attendees: 10 }
];
```

Gunakan kalender yang mengikuti tanggal aktual perangkat (bukan hardcode Juli 2025 dari screenshot). Event dummy dapat dibuat relatif terhadap tanggal saat demo agar kalender tidak selalu tampak kosong, tetapi jangan mengganti data riil project bila sudah ada.

---

## 7. Light mode dan dark mode

- Gunakan mekanisme toggle tema yang **sudah diatur dalam `design.md`**, termasuk atribut root dan penyimpanan preferensi jika sudah diimplementasikan. **Jangan membuat toggle atau localStorage key baru** khusus kalender.
- Semua grid cell, modal, menu, event, view switcher, tooltip, focus ring, dan input harus menggunakan token global.
- Event pastel di dark mode **bukan warna light yang dipaksa dengan opacity**: gunakan pasangan dark pada tabel status di atas.
- Hindari garis putih menyilaukan di dark mode. Gunakan `--color-border` untuk divider.
- Toggle tema tidak menghapus bulan yang sedang dibuka, filter aktif, atau tampilan Month/Week/Day.

### CSS khusus kalender (contoh token ekstensi, tidak mengganti token global)

```css
/* Import/sertakan stylesheet tema global terlebih dahulu. */
.calendar-page {
  --calendar-grid-border: var(--color-border);
  --calendar-cell-bg: var(--color-surface);
  --calendar-cell-muted: var(--color-surface-soft);
  --calendar-cell-hover: var(--color-surface-hover);
  color: var(--color-text);
}

.calendar-shell {
  background: var(--color-surface);
  border: 1px solid var(--color-border);
  border-radius: 14px;
  overflow: hidden;
}

.calendar-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 16px;
}

.calendar-month-grid {
  display: grid;
  grid-template-columns: repeat(7, minmax(0, 1fr));
}

.calendar-day-cell {
  min-width: 0;
  min-height: 124px;
  padding: 9px;
  border-inline-end: 1px solid var(--calendar-grid-border);
  border-block-end: 1px solid var(--calendar-grid-border);
  background: var(--calendar-cell-bg);
}

.calendar-day-cell.is-outside-month {
  background: var(--calendar-cell-muted);
}

.calendar-date.is-today {
  display: inline-grid;
  place-items: center;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  background: var(--color-primary);
  color: var(--color-primary-contrast);
  font-weight: 700;
}

.calendar-event {
  display: block;
  width: 100%;
  min-width: 0;
  padding: 6px 7px;
  border: 1px solid var(--event-border);
  border-radius: 7px;
  background: var(--event-bg);
  color: var(--event-text);
  text-align: left;
  cursor: pointer;
}

.calendar-event .event-title {
  display: block;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
  font-size: 12px;
  font-weight: 650;
}

.calendar-event:focus-visible,
.calendar-toolbar button:focus-visible {
  outline: 2px solid var(--color-primary);
  outline-offset: 2px;
}

/* Variabel event sebaiknya dikendalikan oleh kelas status + token tema. */
.calendar-event.is-approved {
  --event-bg: var(--color-success-soft);
  --event-border: var(--color-border);
  --event-text: var(--color-success);
}
.calendar-event.is-pending {
  --event-bg: var(--color-warning-soft);
  --event-border: var(--color-border);
  --event-text: var(--color-warning);
}
.calendar-event.is-rejected {
  --event-bg: var(--color-danger-soft);
  --event-border: var(--color-border);
  --event-text: var(--color-danger);
}

@media (max-width: 767px) {
  .calendar-day-cell { min-height: 72px; padding: 4px; }
  .calendar-event { padding: 4px; }
  /* Lebih baik tampilkan ringkas + agenda list pada mobile. */
}

@media (prefers-reduced-motion: reduce) {
  .calendar-page *, .calendar-page *::before, .calendar-page *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

**Penting:** CSS tersebut adalah *panduan awal*, bukan pengganti CSS seluruh halaman. Ikuti tema yang ada dan hindari duplikasi style global.

---

## 8. Responsive behavior

| Ukuran layar | Desain yang diharapkan |
|---|---|
| Desktop >=1200px | Month grid penuh 7 kolom, toolbar satu baris bila muat, cell 112–138px+, event 2 baris. |
| Tablet 768–1199px | Toolbar dapat wrap, filter berbaris, cell ±95–115px, label event compact, week view dapat scroll horizontal. |
| Mobile <768px | Judul + CTA bertumpuk, bulan + panah ringkas, view switcher terlihat, gunakan **mini month calendar + agenda list di bawah** atau scroll horizontal terkontrol. Jangan memaksa 7 kolom dengan chip teks lengkap yang tidak terbaca. |

- Pada mobile, mini month menampilkan **dot status/event count**, dan tanggal yang dipilih menampilkan **agenda card list** di bawah kalender. Detail event tidak boleh terpotong.
- Semua kontrol utama minimal area sentuh 44×44px di mobile.
- Tidak boleh muncul **horizontal scroll seluruh halaman** akibat grid; jika week view membutuhkan scroll, batasi hanya pada container kalender.
- Filter dapat dilipat/ditampilkan sebagai panel ringkas untuk menghemat ruang.

---

## 9. Modal detail dan form demo

### Detail jadwal (klik event)
- Nama agenda tegas, status berupa badge, tanggal dan jam, nama ruangan, penyelenggara/pemohon, jumlah peserta, catatan bila ada.
- Tindakan `Tutup`. Untuk role Admin, boleh tampilkan affordance `Lihat detail`/`Review pengajuan` **hanya jika halaman/route benar-benar ada**; jika tidak, tetap UI demo tanpa navigasi rusak.
- Modal width sekitar 480–560px desktop, hampir full-screen di mobile bila diperlukan, border radius 14–16px, soft overlay.

### Buat jadwal (demo)
- Field: `Agenda rapat`, `Ruangan`, `Tanggal`, `Jam mulai`, `Jam selesai`, `Jumlah peserta`, `Catatan`.
- Validasi browser ringan: wajib isi, jam selesai setelah jam mulai, peserta >0. Opsional demo pengecekan overlap berdasar array saat ini, **dengan label simulasi**; bukan pengganti validasi backend.
- CTA `Tambahkan ke kalender demo` agar tidak mengesankan data tersimpan di server.
- Setelah submit berhasil, event muncul pada state frontend dan toast menjelaskan bahwa data tidak permanen.

---

## 10. Struktur file Laravel yang disarankan

Jangan memindahkan folder jika project sudah punya struktur sendiri. Bila belum ada halaman kalender tersendiri, adaptasi minimal:

```text
resources/
└── views/
    ├── layouts/
    │   ├── admin.blade.php                   # REUSE existing
    │   └── petugas.blade.php                 # REUSE existing
    ├── partials/
    │   ├── sidebar-admin.blade.php           # REUSE existing
    │   └── topbar.blade.php                  # REUSE existing
    ├── admin/
    │   └── kalender/
    │       └── index.blade.php               # NEW jika belum ada
    └── petugas/
        └── jadwal/
            └── index.blade.php               # REUSE existing if available

public/ (atau resources/ untuk Vite sesuai project)
├── css/
│   ├── dashboard-theme.css                   # Existing design.md
│   └── calendar.css                          # Tambahan khusus kalender
└── js/
    └── calendar.js                           # Navigasi/filter/modal demo
```

**Jangan membuat dua implementasi kalender dari nol** untuk Admin dan Petugas: pakai komponen Blade kalender bersama jika memungkinkan (mis. `partials/calendar-board.blade.php` atau `components/calendar/...`) dan bedakan CTA/permissions lewat properti tampilan. Ikuti sistem asset (`@vite` atau `asset()`) yang sudah ada, jangan menggandakan bundler.

**Route:** gunakan nama route kalender/jadwal yang sudah tersedia. Jika belum ada dan memang diperlukan agar preview bisa dibuka, tambahkan **GET preview route** sederhana, tanpa middleware/autentikasi/CRUD baru, dan tanpa merusak route lain. Hindari mengubah route login yang sudah ada.

---

## 11. Detail polish agar terasa premium

- Gunakan satu **hierarki visual**: title → toolbar → grid → legenda.
- Kalender adalah komponen fokus; jangan menyempitkannya dengan panel samping yang terlalu besar.
- Event chip: tipografi jelas, pastel terkendali, padding konsisten; perbedaan status mudah dipahami tanpa saturasi berlebihan.
- Micro-interaction hover 120–180ms; jangan ada scale berlebihan.
- Border dan shadow: garis rapi lebih utama daripada shadow tebal.
- Gunakan ikon outline konsisten: `calendar-days`, `chevron-left/right`, `plus`, `clock-3`, `map-pin`, `users`, `filter`, `x`.
- Ruang kosong cukup, jangan menempelkan chips pada tepian cell.
- Hindari semua informasi dicetak pada 7 kolom yang sempit; gunakan ringkasan dan modal.
- Tidak ada teks sisa dari referensi screenshot seperti `Project-kickoff`, `Mark's game`, `July 2025`, atau tombol ungu.

---

## 12. Aksesibilitas dan kualitas

- Gunakan `button` untuk event/aksi, bukan `div onclick` tanpa akses keyboard.
- Berikan `aria-label` untuk tombol panah dan event: misalnya `Lihat detail Rapat Evaluasi Operasional, 6 November pukul 09.00, disetujui`.
- Nyatakan view aktif dengan `aria-pressed`/`aria-selected` sesuai jenis komponen.
- Modal punya dialog semantics (`role="dialog"`, `aria-modal="true"`) dan label yang jelas.
- Warna teks di light/dark tetap terbaca, target WCAG AA.
- Agenda multi-hari, pergantian tahun, Februari kabisat, hari dengan 4+ event, bulan yang butuh 6 minggu, dan tanggal di luar bulan tidak boleh merusak layout.
- Gunakan format Bahasa Indonesia (locale `id-ID`) dan WIB secara konsisten untuk contoh; hindari bug timezone.
- Event disortir berdasarkan jam mulai; overlapping chips jangan tampil bertumpuk secara tidak terbaca.
- Tema, view, dan filter tidak saling mereset tanpa alasan.

---

## 13. Acceptance checklist untuk AI Coding Assistant

- [ ] Sebelum menulis kode, **baca `design.md` utama dan `design-calender.md` ini**.
- [ ] Calendar memakai sidebar/topbar/global token yang sudah ada, tidak membuat tema kedua.
- [ ] Mengikuti screenshot: Month Grid 7 kolom, kartu event pastel, toolbar, CTA.
- [ ] Semua label menggunakan konteks **pemesanan ruang rapat**, bahasa Indonesia.
- [ ] Light dan dark mode tampil konsisten.
- [ ] Mode Bulan, Minggu, Hari benar-benar berpindah konten.
- [ ] Panah navigasi tanggal dan `Hari Ini` berfungsi.
- [ ] Event bisa dibuka dalam detail modal.
- [ ] Filter status/ruangan/search bekerja di frontend.
- [ ] Demo tambah jadwal menampilkan perubahan tanpa klaim tersimpan ke database.
- [ ] Month view aman untuk 4–6 baris minggu dan banyak event.
- [ ] Responsive desktop/tablet/mobile, mobile memiliki agenda list yang tetap terbaca.
- [ ] Keyboard/focus/aria labels dan empty state tidak terlewat.
- [ ] Existing routes, layouts, menu, dan fitur lain tidak rusak.
- [ ] Jika hanya diminta desain, jangan menambahkan backend/dependency tanpa izin.
- [ ] Laporkan file yang dibuat/diubah dan cara membuka halaman preview.

---

## 14. Prompt siap tempel ke GitHub Copilot Agent

> **Baca file `design.md` dan `design-calender.md` pada root project Laravel. Buat atau perbarui halaman Kalender Rapat Admin berdasarkan referensi dalam `design-calender.md`. Pertahankan sepenuhnya shell dashboard saat ini (sidebar, topbar, token warna emerald, font, spacing, light/dark mode). Terapkan Month View sebagai tampilan utama berupa 7 kolom dengan event pastel per status; tambahkan mode Minggu dan Hari, navigasi tanggal, tombol Hari Ini, filter ruangan/status/pencarian, modal detail event, serta modal tambah jadwal versi demo. Gunakan Laravel Blade, CSS, dan JavaScript sesuai stack yang sudah ada. Semua interaksi demo berjalan di browser menggunakan data dummy. Jangan membuat atau mengubah backend, database, model, migration, auth, API, atau fungsi project lain. Buat komponen yang reusable agar kalender bisa dipakai juga pada halaman jadwal Petugas. Pastikan responsif, aksesibel, dark mode bagus, dan tidak ada teks/warna ungu dari screenshot referensi. Setelah selesai, jelaskan file yang diubah dan URL preview yang benar sesuai route yang ditemukan di project.**

---

**Ringkasan identitas:** `Clean Calendar UI` + `Emerald Enterprise Dashboard` + `Soft Pastel Events` + `Functional Frontend Demo` + `Shared Light/Dark Theme`.
