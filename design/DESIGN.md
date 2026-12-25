---
name: "Politeknik Pariwisata Banua — Editorial Portal"
description: "Sistem desain bergaya majalah perjalanan editorial untuk portal publik dan panel admin Politeknik Pariwisata Banua."
source_stitch_project: "Poltekpar Banua Portal Web (projects/1352421670500739695)"
---

# Design System — Portal Politeknik Pariwisata Banua

Dokumen ini menjadi acuan tunggal warna, tipografi, jarak, dan komponen hasil ekspor dari proyek Stitch **Poltekpar Banua Portal Web**. Konfigurasi token Tailwind yang identik tersimpan di [`tailwind.config.js`](tailwind.config.js).

## 1. Karakter Visual & Prinsip Desain

Antarmuka bergaya **majalah perjalanan editorial**, bukan template SaaS: fotografi berukuran besar, komposisi asimetris, ruang kosong (*whitespace*) lega, tipografi serif berkarakter (`Fraunces`), dan sans-serif bersih (`Work Sans`).

### Boleh & Jangan
- **Boleh:** Sudut nyaris tajam (`2px`–`4px`), garis pemisah tipis (`1px solid #DFBECB`), foto beresolusi tinggi, kontras tonal datar, serta ikon **Material Symbols Outlined**.
- **Boleh:** Gunakan `tabular-nums` untuk harga (`Rp 1.450.000`), durasi, tanggal, nomor halaman, dan angka metrik admin.
- **Jangan:** Gunakan gradasi ungu atau efek *glassmorphism* (`backdrop-blur`).
- **Jangan:** Gunakan bayangan berat (*drop shadow*).
- **Jangan:** Gunakan emoji sebagai ikon.
- **Jangan:** Tambahkan fitur pemesanan, keranjang, atau pembayaran paket wisata.

---

## 2. Warna

Palet utama bertumpu pada **Pink Raspberry (`#B83269`)**, aksen **Pink Muda (`#F6C1D3`)**, latar **Putih Pink (`#FFF6F8`)**, dan teks **Plum Gelap (`#2E1A24`)**.

| Token Tailwind | Nilai Hex | Peran Penggunaan |
|---|---|---|
| `primary` | `#B83269` | Warna utama: navbar publik, tombol aksi utama, tautan aktif, menu sidebar aktif, indikator halaman aktif |
| `on-primary` | `#FFFFFF` | Teks & ikon di atas latar `primary` |
| `primary-hover` | `#8C0749` | Status *hover* tombol utama, batas bawah navbar, header drawer menu mobile |
| `primary-container` | `#FFD9E2` | Kontainer aksen lembut untuk elemen sorotan |
| `on-primary-container` | `#3E001C` | Teks kontras tinggi di atas `primary-container` |
| `secondary` | `#F6C1D3` | Aksen editorial: garis bawah menu aktif di navbar, kotak tanggal pengumuman, badge status **Terbit**, teks pendukung di footer/sidebar gelap |
| `on-secondary` | `#2E1A24` | Teks di atas latar `secondary` |
| `surface` | `#FFF6F8` | Latar belakang utama halaman publik dan area konten admin |
| `on-surface` | `#2E1A24` | Teks utama, latar **footer publik**, dan latar **sidebar admin** |
| `surface-container-lowest` | `#FFFFFF` | Permukaan kartu, tabel, input formulir, dan panel login |
| `surface-container-low` | `#FFECF2` | Latar section selang-seling (Sambutan Direktur), header tabel, hover baris, dropzone unggah foto, kotak catatan |
| `surface-container` | `#FCD9E7` | Latar tombol *disabled* dan hover dropzone unggah foto |
| `on-surface-variant` | `#58404B` | Teks sekunder, deskripsi kartu, metadata, placeholder, garis pembatas internal sidebar gelap |
| `outline` | `#8B6F7C` | Garis tegas bila diperlukan untuk kontras batas lebih kuat |
| `outline-variant` | `#DFBECB` | Garis batas tipis (`1px`) kartu, tabel, input, pemisah section, dan border frame |
| `error` | `#BA1A1A` | Teks/aksi hapus foto galeri dan status kesalahan |
| `on-error` | `#FFFFFF` | Teks di atas latar `error` |
| `success` | `#006E21` | Status berhasil |
| `on-success` | `#FFFFFF` | Teks di atas latar `success` |

---

## 3. Tipografi

Memadukan **Fraunces** (serif editorial, Google Fonts `opsz 9..144`, bobot `500` & `600`) untuk judul/kutipan/angka tanggal, dengan **Work Sans** (bobot `400`, `500`, `600`) untuk isi, navigasi, label, tombol, dan tabel.

| Family Token | Font Stack | Penggunaan |
|---|---|---|
| `font-display` | `"Fraunces", sans-serif` | Tajuk utama hero (`display-lg` / `display-lg-mobile`) |
| `font-headline` | `"Fraunces", sans-serif` | Tajuk section, judul halaman, blockquote sambutan, judul merek footer/sidebar |
| `font-title` | `"Fraunces", sans-serif` | Judul kartu (`title-lg`), angka kotak tanggal pengumuman |
| `font-body` | `"Work Sans", sans-serif` | Paragraf, deskripsi, sel tabel, `title-md` |
| `font-label` | `"Work Sans", sans-serif` | Navigasi, tombol, label formulir, badge status, eyebrow kategori |

### Skala Ukuran & Spasi Huruf

| Token Tailwind | Font | Ukuran | Line Height | Letter Spacing | Berat | Penggunaan Umum |
|---|---|---|---|---|---|---|
| `text-display-lg` | Fraunces | `56px` | `62px` | `-0.5px` | `600` | Judul hero desktop & judul detail paket |
| `text-display-lg-mobile` | Fraunces | `32px` | `38px` | `-0.25px` | `600` | Judul hero mobile |
| `text-headline-lg` | Fraunces | `36px` | `42px` | `-0.25px` | `600` | Tajuk section desktop, kutipan sambutan, angka metrik admin |
| `text-headline-lg-mobile` | Fraunces | `28px` | `34px` | `-0.2px` | `600` | Tajuk section mobile |
| `text-headline-md` | Fraunces | `24px` | `30px` | `0px` | `600` | Subjudul halaman, judul kartu besar, judul formulir |
| `text-title-lg` | Fraunces | `20px` | `26px` | `0px` | `500` | Judul kartu kecil, angka tanggal pengumuman, harga mobile |
| `text-title-md` | Work Sans | `16px` | `24px` | `0px` | `600` | Nama direktur, judul item daftar pengumuman, harga kartu |
| `text-body-lg` | Work Sans | `16px` | `26px` | `0px` | `400` | Lead hero, paragraf sambutan, isi artikel & detail paket |
| `text-body-md` | Work Sans | `14px` | `22px` | `0px` | `400` | Ringkasan kartu, teks bantuan, sel tabel, konten footer |
| `text-label-lg` | Work Sans | `14px` | `20px` | `0.25px` | `600` | Teks tombol, tautan navigasi, label input, aksi baris tabel |
| `text-label-sm` | Work Sans | `12px` | `16px` | `0.5px` | `500` | Eyebrow huruf kapital (`uppercase`), tanggal, badge status, header kolom tabel |

### Ikonografi
- Menggunakan **Material Symbols Outlined** (`wght 100..700, FILL 0..1`).
- Aturan CSS ikon pada semua halaman: `display: inline-block; width: 1em; height: 1em; line-height: 1 !important; overflow: hidden; vertical-align: middle;` serta `aria-hidden="true"` untuk ikon dekoratif.
- Ikon yang dipakai di layar: `explore`, `menu`, `close`, `arrow_forward`, `arrow_back`, `chevron_left`, `chevron_right`, `add`, `map`, `hotel`, `restaurant`, `location_on`, `schedule`, `school`, `mail`, `lock`, `dashboard`, `luggage`, `article`, `group`, `logout`, `open_in_new`, `cloud_upload`, `image`.

---

## 4. Jarak, Grid, & Tata Letak

### Token Jarak (`spacing`)

| Token Tailwind | Nilai | Penggunaan Umum |
|---|---|---|
| `gutter-xs` | `4px` | Jarak label-ke-input, eyebrow-ke-judul, padding vertikal badge |
| `gutter-sm` | `8px` | Jarak ikon-ke-teks, padding horizontal badge, celah tombol paginasi |
| `gutter-md` | `16px` | Padding mobile (`px-gutter-md`), padding sel tabel, padding kotak informasi |
| `gutter-lg` | `24px` | Padding kartu & input (`p-gutter-lg`, `px-gutter-lg`), jarak antar kartu |
| `gutter-xl` | `32px` | Padding horizontal kontainer desktop (`px-gutter-xl`), gap grid 12 kolom utama |
| `section-md` | `48px` | Padding atas hero, footer (`py-section-md`), jarak bawah mobile |
| `section-lg` | `72px` | Padding vertikal antar section editorial desktop (`py-section-lg`) |
| `page-margin` | `24px` | Margin halaman standar |

### Struktur Grid & Breakpoint
- **Desktop (`1366 px`):** Kontainer `max-w-7xl mx-auto px-gutter-xl`, sistem **Grid 12 kolom** (`grid-cols-12 gap-gutter-xl`):
  - **Hero Beranda:** 5 kolom teks / 7 kolom foto besar (`h-[520px]`).
  - **Sambutan Direktur:** 4 kolom potret (`h-[420px]`) / 1 kolom kosong / 7 kolom kutipan (`col-start-6`).
  - **Detail Paket Wisata:** 8 kolom foto utama (`h-[460px]`) + deskripsi / 4 kolom panel ringkasan atribut (`aside`).
  - **Berita & Pengumuman Beranda:** Asimetris (berita utama di kiri, daftar pengumuman bertanggal di kanan — 5 kolom).
  - **Program Studi & Fasilitas:** 6 kolom / 6 kolom.
  - **Galeri Detail Paket:** 3 kolom sama besar (`col-span-4`, `h-56`).
  - **Login Admin:** Split 6 kolom foto gelap / 6 kolom kartu form login (`max-w-md`).
  - **Panel Admin:** Sidebar tetap `w-64 shrink-0 min-h-screen` + area `main` fleksibel (`flex-1 p-gutter-xl`).
  - **Footer:** 5 kolom identitas / 3 kolom navigasi / 4 kolom kontak.
- **Mobile (`360 px`):** Tata letak 1 kolom penuh (`max-w-[360px]` pada mockup pratinjau Stitch) dengan padding horizontal `px-gutter-md` (`16px`). Navbar beralih ke tinggi `h-16` dengan tombol hamburger (`w-10 h-10`) dan drawer navigasi vertikal.

---

## 5. Bentuk, Elevasi, & Transisi

### Radius Sudut (`borderRadius`)
- `rounded-none`: `0px`
- `rounded-sm`: `2px` — **default hampir semua komponen** (tombol, kartu, input, tabel, foto, badge, thumbnail galeri, dropzone).
- `rounded-DEFAULT` / `rounded-md`: `4px`
- `rounded-lg`: `6px`
- `rounded-full`: `9999px` (tersedia di config, jarang dipakai agar kesan editorial tetap tajam).

### Elevasi
- **Datar (tanpa drop shadow):** Hirarki dibentuk oleh kontras permukaan (`#FFF6F8` → `#FFECF2` → `#FFFFFF` / `#2E1A24`) dan border `1px solid #DFBECB` (`border-outline-variant`).

### Gerak & Transisi (`motion`)
- `duration-state-change`: `150ms`, `ease-out` — hover tombol, tautan, baris tabel, dan border kartu interaktif.
- `duration-surface-enter`: `250ms`, `cubic-bezier(0.2, 0, 0, 1)` — buka/tutup panel atau menu navigasi mobile.

---

## 6. Katalog Komponen

Sumber kanonis komponen dasar ada di folder [`components/`](components/) (`button.html`, `card.html`, `input-field.html`, `table.html`, `typography.html`). Berikut ringkasan komponen utama beserta pola kelas Tailwind yang digunakan lintas layar:

### Navigasi & Kerangka
- **Navbar Publik (Desktop):** `bg-primary text-on-primary border-b border-primary-hover`, tinggi `h-20`. Item aktif memakai `border-b-2 border-secondary pb-1`. Tombol **Portal Admin** menggunakan `bg-surface-container-lowest text-primary hover:bg-secondary hover:text-on-secondary px-gutter-md py-gutter-sm rounded-sm`.
- **Navbar Publik (Mobile):** `h-16`, tombol menu `w-10 h-10 bg-primary-hover text-on-primary rounded-sm`, panel drawer `bg-primary-hover border-t border-primary` dengan atribut `hidden` saat tertutup.
- **Sidebar Admin (Desktop):** `w-64 shrink-0 bg-on-surface text-surface border-r border-outline-variant`. Item aktif `bg-primary text-on-primary rounded-sm`; item biasa `hover:bg-on-surface-variant`. Footer sidebar menampilkan nama pengguna, peran, dan tautan **Keluar**.
- **Breadcrumb:** `flex items-center gap-gutter-sm text-on-surface-variant` dengan pemisah ikon `chevron_right`.
- **Footer Publik:** `bg-on-surface text-surface border-t border-outline-variant py-section-md`, label kolom `text-secondary uppercase`, teks isi `text-surface`.

### Tombol (`components/button.html`)
- **Primary (`button-primary`):** `bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-3 rounded-sm font-label text-label-lg transition-colors duration-state-change`
- **Secondary (`button-secondary`):** `bg-surface-container-lowest text-primary border border-primary hover:bg-surface-container-low px-gutter-lg py-3 rounded-sm font-label text-label-lg`
- **Disabled (`button-primary-disabled`):** `bg-surface-container text-on-surface-variant opacity-60 cursor-not-allowed px-gutter-lg py-3 rounded-sm`
- **Icon (`button-icon`):** `w-10 h-10 bg-surface-container-lowest text-on-surface border border-outline-variant hover:bg-surface-container-low rounded-sm`
- **With Icon (`button-with-icon`):** Seperti primary dengan `gap-gutter-sm` dan ikon `text-title-md` di kiri teks.

### Kartu (`components/card.html`)
- **Elevated / Informasi (`card-elevated`):** `bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-lg` (dipakai untuk Program Studi dan kartu metrik dashboard).
- **Action (`card-action`):** Kartu putih berborder tipis dengan footer dipisah `border-t border-outline-variant` berisi harga (`tabular-nums`) di kiri dan tautan aksi `Lihat Detail` + ikon `arrow_forward` di kanan.
- **Interactive (`card-interactive`):** Kartu `<a class="group ...">` dengan `hover:border-primary`, thumbnail penuh di atas, dan judul berubah ke `group-hover:text-primary`.
- **Pengumuman Bertanggal:** Item `<li>` dalam kontainer `divide-y divide-outline-variant`, memuat kotak tanggal `bg-secondary text-on-secondary px-gutter-md py-gutter-sm rounded-sm min-w-16 text-center` (angka `font-headline text-title-lg tabular-nums`, bulan/tahun `uppercase text-label-sm`).
- **Kartu Paket Mobile (Ringkas):** Layout horizontal `flex`, gambar `w-24 h-28 object-cover shrink-0`, konten kanan `p-gutter-sm`.

### Formulir & Unggah Berkas (`components/input-field.html`)
- **Input Teks / Number / Select / Textarea (`input-field-text`):** `w-full bg-surface-container-lowest border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-sm px-gutter-md py-3` (di panel admin sering `py-2.5`), label `font-label text-label-lg`, teks bantuan `font-label text-label-sm text-on-surface-variant`.
- **Input Dengan Ikon (`input-field-icon`):** Kontainer `relative flex items-center`, ikon `absolute left-3 text-on-surface-variant pointer-events-none`, input memakai `pl-10`.
- **Checkbox:** `rounded-sm border-outline-variant text-primary focus:ring-primary`.
- **Dropzone Unggah Galeri Foto:** `<label>` dengan `border border-dashed border-primary bg-surface-container-low hover:bg-surface-container rounded-sm p-gutter-lg`, ikon `cloud_upload`, informasi batas `"JPG, PNG, WEBP — Maksimal 2 MB"`, dan `<input type="file" multiple accept=".jpg,.jpeg,.png,.webp" class="sr-only">`.
- **Kartu Thumbnail Galeri Admin:** `border border-outline-variant rounded-sm p-gutter-sm`, gambar `h-28 object-cover rounded-sm`, keterangan foto + tombol `Hapus` berwarna `text-error`.

### Tabel, Badge Status, & Paginasi (`components/table.html`)
- **Tabel Interaktif (`table-interactive`):** Pembungkus `bg-surface-container-lowest border border-outline-variant rounded-sm overflow-x-auto`. Header `bg-surface-container-low border-b border-outline-variant`, teks `uppercase text-label-sm text-on-surface-variant`. Isi `divide-y divide-outline-variant`, hover baris `hover:bg-surface-container-low`. Kolom angka (durasi, harga) memakai `tabular-nums`, harga rata kanan (`text-right`).
- **Badge Status:**
  - **Terbit:** `px-gutter-sm py-gutter-xs rounded-sm bg-secondary text-on-secondary font-label text-label-sm`
  - **Draf:** `px-gutter-sm py-gutter-xs rounded-sm bg-surface-container-low text-on-surface-variant border border-outline-variant font-label text-label-sm`
- **Paginasi:** Kontainer `pt-gutter-lg border-t border-outline-variant flex items-center justify-between`. Info rentang `tabular-nums`; tombol halaman `w-10 h-10 rounded-sm` (aktif: `bg-primary text-on-primary`; nonaktif: `bg-surface-container-lowest border border-outline-variant hover:border-primary`; disabled: `bg-surface-container-low opacity-50 cursor-not-allowed`).

---

## 7. Gaya Bahasa & Format Data

- **Bahasa:** Bahasa Indonesia baku, hangat, kuratorial, dan informatif.
- **Harga:** `Rp 1.450.000` (titik sebagai pemisah ribuan, spasi setelah `Rp`).
- **Durasi:** `3 Hari 2 Malam` atau `4 Hari` (di kolom ringkas tabel).
- **Tanggal:** `23 Desember 2026` (bulan lengkap di artikel/daftar) atau `22 Des 2026` (singkat di badge kalender/ringkasan admin).
- **Label Aksi:** Spesifik seperti `Jelajahi Paket Wisata`, `Baca Detail Paket`, `Masuk ke Dashboard`, `Simpan Paket Wisata`, `Unggah Foto Galeri Baru`.

---

## 8. Peta Berkas Ekspor (`design/`)

Seluruh HTML telah disesuaikan jalur relatif asetnya (`../tailwind.config.js` dan `../images/*.jpg`) agar dapat dibuka langsung di browser secara lokal. Tangkapan layar dirender pada lebar **1366 px** (desktop) dan **360 px** (mobile) dalam format WebP dari renderer Stitch.

| Halaman | HTML Desktop | Tangkapan Layar Desktop (1366 px) | HTML Mobile | Tangkapan Layar Mobile (360 px) |
|---|---|---|---|---|
| Beranda | [`desktop/BerandaDesktop.html`](desktop/BerandaDesktop.html) | [`screenshots/desktop/BerandaDesktop.webp`](screenshots/desktop/BerandaDesktop.webp) | [`mobile/BerandaMobile.html`](mobile/BerandaMobile.html) | [`screenshots/mobile/BerandaMobile.webp`](screenshots/mobile/BerandaMobile.webp) |
| Daftar Paket Wisata | [`desktop/DaftarPaketWisataDesktop.html`](desktop/DaftarPaketWisataDesktop.html) | [`screenshots/desktop/DaftarPaketWisataDesktop.webp`](screenshots/desktop/DaftarPaketWisataDesktop.webp) | [`mobile/DaftarPaketWisataMobile.html`](mobile/DaftarPaketWisataMobile.html) | [`screenshots/mobile/DaftarPaketWisataMobile.webp`](screenshots/mobile/DaftarPaketWisataMobile.webp) |
| Detail Paket Wisata | [`desktop/DetailPaketWisataDesktop.html`](desktop/DetailPaketWisataDesktop.html) | [`screenshots/desktop/DetailPaketWisataDesktop.webp`](screenshots/desktop/DetailPaketWisataDesktop.webp) | [`mobile/DetailPaketWisataMobile.html`](mobile/DetailPaketWisataMobile.html) | [`screenshots/mobile/DetailPaketWisataMobile.webp`](screenshots/mobile/DetailPaketWisataMobile.webp) |
| Daftar Berita | [`desktop/DaftarBeritaDesktop.html`](desktop/DaftarBeritaDesktop.html) | [`screenshots/desktop/DaftarBeritaDesktop.webp`](screenshots/desktop/DaftarBeritaDesktop.webp) | [`mobile/DaftarBeritaMobile.html`](mobile/DaftarBeritaMobile.html) | [`screenshots/mobile/DaftarBeritaMobile.webp`](screenshots/mobile/DaftarBeritaMobile.webp) |
| Detail Berita | [`desktop/DetailBeritaDesktop.html`](desktop/DetailBeritaDesktop.html) | [`screenshots/desktop/DetailBeritaDesktop.webp`](screenshots/desktop/DetailBeritaDesktop.webp) | [`mobile/DetailBeritaMobile.html`](mobile/DetailBeritaMobile.html) | [`screenshots/mobile/DetailBeritaMobile.webp`](screenshots/mobile/DetailBeritaMobile.webp) |
| Login Admin | [`desktop/LoginAdminDesktop.html`](desktop/LoginAdminDesktop.html) | [`screenshots/desktop/LoginAdminDesktop.webp`](screenshots/desktop/LoginAdminDesktop.webp) | [`mobile/LoginAdminMobile.html`](mobile/LoginAdminMobile.html) | [`screenshots/mobile/LoginAdminMobile.webp`](screenshots/mobile/LoginAdminMobile.webp) |
| Dashboard Admin | [`desktop/DashboardAdminDesktop.html`](desktop/DashboardAdminDesktop.html) | [`screenshots/desktop/DashboardAdminDesktop.webp`](screenshots/desktop/DashboardAdminDesktop.webp) | [`mobile/DashboardAdminMobile.html`](mobile/DashboardAdminMobile.html) | [`screenshots/mobile/DashboardAdminMobile.webp`](screenshots/mobile/DashboardAdminMobile.webp) |
| Kelola Paket Wisata | [`desktop/KelolaPaketWisataDesktop.html`](desktop/KelolaPaketWisataDesktop.html) | [`screenshots/desktop/KelolaPaketWisataDesktop.webp`](screenshots/desktop/KelolaPaketWisataDesktop.webp) | [`mobile/KelolaPaketWisataMobile.html`](mobile/KelolaPaketWisataMobile.html) | [`screenshots/mobile/KelolaPaketWisataMobile.webp`](screenshots/mobile/KelolaPaketWisataMobile.webp) |

### Aset Pendukung
- `tailwind.config.js` — konfigurasi token Tailwind lengkap dari Stitch.
- `components/` — 5 berkas referensi komponen (`button.html`, `card.html`, `input-field.html`, `table.html`, `typography.html`).
- `images/` — 7 foto referensi dari proyek Stitch (`hero_banua_river.jpg`, `director_portrait.jpg`, `facility_hotel_lab.jpg`, `news_campus_culinary.jpg`, `paket_bekantan.jpg`, `paket_loksado.jpg`, `paket_sasirangan.jpg`).

> **Catatan Implementasi:** Tidak ada kode Laravel yang dibuat pada tahap ini. Halaman tambahan yang tercantum di `docs/PRD.md` namun belum memiliki mockup khusus di Stitch (Visi & Misi, Daftar & Detail Pengumuman, CRUD modul lain di admin) harus mengikuti token dan komponen di dokumen ini saat memasuki tahap implementasi.
