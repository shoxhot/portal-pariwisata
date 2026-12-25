# PRD Portal Politeknik Pariwisata Banua
UAS Web, Project 15 (institusi fiktif)

## 1. Latar belakang dan tujuan
Portal resmi sebagai pusat informasi kampus sekaligus etalase paket wisata edukasi, dengan konten yang dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, sekolah/mitra peminat wisata edukasi
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
- Beranda: hero, sambutan direktur, berita terbaru, pengumuman, paket wisata unggulan, program studi, fasilitas, footer
- Visi dan misi
- Program studi dan fasilitas
- Berita: daftar berpaginasi, pencarian, detail (URL slug)
- Pengumuman: daftar berpaginasi dan detail
- Paket wisata: daftar berpaginasi, detail (slug) berisi destinasi, durasi, harga, deskripsi, dan galeri foto

## 4. Fitur admin
Login, logout, dashboard, CRUD: hero, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, paket wisata beserta galeri, pengguna.

## 5. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman | ya | ya |
| Konten lain dan paket wisata | ya | tidak (403) |
| Pengguna | ya | tidak (403) |

## 6. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| posts | title, slug (unik), body, image, type (berita/pengumuman), published_at |
| pages | key (sambutan/visi_misi), title, body, image |
| hero_slides | title, subtitle, image, order |
| study_programs | name, slug (unik), level, description, image |
| facilities | name, description, image |
| tour_packages | title, slug (unik), destination, duration_days, price, description, cover_image, is_published |
| tour_galleries | tour_package_id, image, caption |

Relasi: satu tour_package punya banyak tour_galleries (hapus paket ikut menghapus galerinya, termasuk berkasnya).

## 7. Kebutuhan non-fungsional
Responsif, validasi server (Form Request), CSRF, hash password, paginasi, slug unik. Unggahan gambar hanya jpg/png/webp, maksimal 2 MB.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online). Gunakan Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
Pemesanan dan pembayaran paket wisata, PMB online, SIAKAD.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Paket berstatus tidak terbit tidak tampil dan URL-nya menghasilkan 404
- Editor ditolak (403) pada manajemen pengguna dan paket wisata
- Dua judul paket yang sama menghasilkan slug berbeda
- Tampilan rapi pada lebar 360 px dan 1366 px

## 11. Feature test minimal
1. Editor mendapat 403 di manajemen pengguna
2. Tamu diarahkan ke login saat membuka admin
3. Admin bisa membuat paket wisata
4. Validasi menolak paket tanpa judul
5. Paket tidak terbit menghasilkan 404
