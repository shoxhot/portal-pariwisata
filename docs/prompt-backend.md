Baca AGENTS.md. Berdasarkan docs/PRD.md, buat migration, model,
relasi, factory, dan seeder. Ambil akun admin dan editor dari
ADMIN_EMAIL, ADMIN_PASSWORD, EDITOR_EMAIL, EDITOR_PASSWORD di .env.
Kode harus berjalan di MySQL dan PostgreSQL.
Simpan prompt ini ke docs/prompt-backend.md.

Jangan baca .env. Variabel ADMIN_EMAIL, ADMIN_PASSWORD,
EDITOR_EMAIL, dan EDITOR_PASSWORD sudah saya isi. Panggil lewat
config, lalu tambahkan nama variabelnya (tanpa nilai) ke .env.example.

Lanjut tahap 2 sesuai docs/PRD.md. Jangan baca .env.
Buat login, logout, dan role admin/editor dengan middleware dan
Policy. Tanpa registrasi publik. Batasi percobaan login.
Editor hanya boleh mengelola berita dan pengumuman.
Buat feature test: editor mendapat 403 pada manajemen pengguna,
dan tamu diarahkan ke login. Pastikan test memakai SQLite
in-memory, bukan database MySQL saya.
Tambahkan prompt ini ke docs/prompt-backend.md.
