# PRD Portal Institusi Arunika Pascasarjana

## 1. Informasi Proyek, Latar Belakang, dan Tujuan
- Nama: Arunika Pascasarjana.
- Jenis: Portal informasi pendidikan pascasarjana dan Content Management System (CMS).
- Jenjang pendidikan: Magister (S2) dan Doktor (S3).
- Portal menjadi pusat informasi resmi yang kontennya dikelola melalui CMS.

Tujuan:
1. Menyediakan informasi Sekolah Pascasarjana.
2. Menampilkan informasi program S2 dan S3.
3. Menyediakan jadwal dan informasi seminar.
4. Menyediakan berita dan pengumuman.
5. Memudahkan pengelolaan konten melalui CMS.
6. Menghasilkan website yang responsif, aman, dan mudah dikembangkan.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, dosen, peneliti, sivitas akademika, mitra, dan masyarakat umum.
- Editor: mengelola konten sesuai hak akses yang diberikan.
- Admin: mengelola seluruh konten, pengguna, dan hak akses.

## 3. Fitur Publik
- Beranda: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, seminar unggulan, dan footer.
- Profil: gambaran umum, sejarah, visi-misi, tujuan, dan struktur organisasi jika tersedia.
- Program S2: deskripsi, tujuan, informasi program, dan profil lulusan jika tersedia.
- Program S3: deskripsi, tujuan, informasi program, dan profil lulusan jika tersedia.
- Seminar: daftar, detail, tanggal, waktu, lokasi, deskripsi, gambar, narasumber, dan tautan pendaftaran jika tersedia.
- Berita: daftar, detail, gambar, tanggal publikasi, dan pagination.
- Pengumuman: daftar, detail, tanggal, lampiran jika tersedia, dan pagination.
- Fasilitas: nama, deskripsi, kategori, dan foto.
- Kontak: alamat, email, telepon, media sosial, dan peta jika tersedia.
- Gunakan placeholder untuk informasi resmi yang belum tersedia.

Status seminar:
- `draft`: belum ditampilkan kepada publik.
- `published`: dapat ditampilkan kepada publik.
- `archived`: disimpan sebagai arsip dan tidak ditampilkan sebagai seminar aktif.

## 4. Fitur CMS
- Login, logout, dan pemulihan password.
- Dashboard berisi ringkasan berita, pengumuman, seminar, dan program studi.
- CRUD seminar.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- Pengelolaan profil institusi.
- Pengelolaan fasilitas.
- Pengelolaan informasi kontak.
- Manajemen pengguna dan role.
- Pengelolaan gambar dan berkas melalui Supabase Storage.

## 5. Hak Akses
- Admin: memiliki akses seluruh modul, termasuk tambah, lihat, edit, hapus, manajemen pengguna, dan pengaturan role.
- Editor: dapat mengelola berita, pengumuman, seminar, program studi, serta konten lain yang secara eksplisit diizinkan.
- Editor tidak boleh mengakses manajemen pengguna atau mengubah role.
- Terapkan otorisasi di backend menggunakan Middleware, Policy, atau Gate Laravel.
- Menyembunyikan menu pada antarmuka saja tidak cukup sebagai pembatasan akses.

## 6. Data dan Rancangan Database
Tabel utama:
- `users`: akun dan role pengguna.
- `programs`: informasi program S2 dan S3.
- `seminars`: jadwal dan informasi seminar.
- `news`: berita.
- `announcements`: pengumuman.
- `facilities`: informasi fasilitas.

Field inti:
- `users`: name, email, password, role.
- `programs`: name, slug, degree_level, description, content, image, status.
- `seminars`: title, slug, description, content, image, event_date, event_time, location, registration_url, status, created_by.
- `news`: title, slug, excerpt, content, featured_image, status, published_at, created_by.
- `announcements`: title, slug, content, attachment, status, published_at, created_by.
- `facilities`: name, slug, description, image.

Ketentuan:
- Gunakan primary key, foreign key, timestamps, tipe data yang sesuai, dan relasi yang benar.
- Minimal empat tabel utama selain `users`.
- Struktur database harus mendukung seluruh fitur dalam PRD.

## 7. Kebutuhan Non-Fungsional, Validasi, dan Pengujian
- Responsif pada desktop, tablet, dan perangkat mobile.
- Semua input divalidasi di server.
- Terapkan autentikasi, otorisasi, dan CSRF protection.
- Password wajib menggunakan hashing.
- Validasi field wajib, email, panjang teks, tanggal, URL, file, status, dan keunikan slug.
- Slug konten publik harus unik.
- Daftar data menggunakan pagination.
- Validasi tipe dan ukuran file unggahan.
- Sediakan minimal lima feature test dan pastikan seluruhnya lulus.

Pengujian minimal:
1. Login Admin berhasil.
2. Pengguna tanpa login ditolak saat mengakses dashboard.
3. Admin dapat mengakses manajemen pengguna.
4. Editor mendapat HTTP 403 saat mengakses manajemen pengguna.
5. CRUD konten dan publikasi seminar berjalan sesuai aturan.

Gunakan `php artisan test`.

## 8. Teknologi dan Infrastruktur
- Backend: Laravel 13.
- Frontend: Blade, Tailwind CSS, Alpine.js.
- Asset bundler: Vite.
- Database: Supabase PostgreSQL.
- File storage: Supabase Storage.
- Desain UI/UX: Google Stitch.
- Coding agent: OpenCode.
- Deployment: Vercel.

Ketentuan:
- Laravel menggunakan koneksi database `pgsql`.
- Gunakan Eloquent ORM, migration, seeder, dan relasi Laravel.
- Hindari raw SQL dan sintaks khusus MySQL yang mengurangi kompatibilitas PostgreSQL.
- Service-role key hanya boleh digunakan di sisi server.
- Simpan kredensial dalam environment variables.
- Jangan mengunggah `.env` ke Git.
- Verifikasi kompatibilitas runtime Laravel, proses build, dan penyajian asset sebelum deployment Vercel.
- Jangan mengubah konfigurasi Supabase atau menonaktifkan layanan yang sedang digunakan tanpa audit dan persetujuan.

## 9. Keamanan dan Batasan Sistem
Keamanan:
- Lindungi autentikasi, sesi, dan akses berdasarkan role.
- Terapkan validasi server dan CSRF protection.
- Lindungi kredensial database dan service-role key.
- Pastikan unggahan file divalidasi.
- Jangan menjalankan operasi database destruktif tanpa persetujuan.

Di luar lingkup:
- Sistem KRS dan pengelolaan nilai.
- Sistem akademik atau SIAKAD lengkap.
- Pembayaran pendidikan.
- PMB online lengkap.
- Fitur lain yang tidak ditetapkan dalam PRD.

## 10. Kriteria Selesai
1. Website publik dan CMS berfungsi.
2. Fitur publik sesuai kebutuhan portal tersedia.
3. Informasi program S2 dan S3 dapat ditampilkan dan dikelola.
4. Seminar memiliki daftar, detail, dan status publikasi yang berfungsi.
5. Admin dan Editor memiliki pembatasan akses yang benar.
6. Minimal empat tabel utama selain `users` tersedia.
7. Validasi server, pagination, dan slug unik berfungsi.
8. Database Supabase PostgreSQL dapat digunakan oleh aplikasi.
9. Berkas gambar dan unggahan disimpan melalui Supabase Storage.
10. Minimal lima feature test lulus, termasuk pengujian HTTP 403.
11. Tampilan responsif pada lebar 360 px, 768 px, dan 1366 px.
12. Website berhasil di-deploy dan diuji pada lingkungan Vercel.
