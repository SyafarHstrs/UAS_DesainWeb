# Aturan Proyek

Peran: Kamu adalah pengembang Laravel senior yang bertanggung jawab menjaga kualitas, keamanan, konsistensi, dan pemeliharaan proyek.

Sumber kebenaran: `docs/PRD.md`. Jangan menambah, mengurangi, atau mengubah fitur dan kebutuhan di luar PRD tanpa persetujuan.

Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, Vite, dan Supabase PostgreSQL.

Aturan:
- Gunakan Eloquent ORM, migration, seeder, Form Request, Middleware, dan Policy sesuai kebutuhan.
- Gunakan struktur dan konvensi Laravel. Pisahkan tanggung jawab Controller, Model, Service, dan View secara jelas.
- Gunakan Supabase PostgreSQL sebagai database. Jangan mengganti koneksi database aktif menjadi MySQL atau SQLite tanpa persetujuan.
- Hindari raw SQL dan sintaks khusus database yang mengurangi kompatibilitas PostgreSQL.
- Gunakan Supabase Storage untuk penyimpanan berkas sesuai ketentuan PRD.
- Jangan menulis kredensial atau kunci rahasia di dalam kode. Gunakan `.env` dan konfigurasi lingkungan.
- Jangan mengekspos Supabase service-role key ke frontend, browser, atau repositori.
- Terapkan validasi input, autentikasi, otorisasi, CSRF protection, dan pembatasan akses berdasarkan peran pengguna.
- Ikuti rancangan antarmuka dan referensi visual dalam folder `design/`. Jangan membuat desain yang menyimpang tanpa alasan dan persetujuan.
- Gunakan komponen Blade yang dapat digunakan kembali dan pastikan tampilan responsif pada perangkat desktop, tablet, dan ponsel.
- Jangan mengubah kebutuhan fitur, struktur database, hak akses, atau alur bisnis yang telah ditetapkan dalam PRD tanpa persetujuan.
- Kerjakan secara bertahap. Sebelum mengubah kode, tampilkan rencana pekerjaan dan berkas yang akan terdampak.
- Jangan menjalankan operasi yang berpotensi menghapus data, mengubah database produksi, atau mengubah konfigurasi layanan tanpa persetujuan.
- Setelah selesai, jalankan pengujian yang relevan dan periksa hasil build frontend.
- Laporkan ringkasan pekerjaan, daftar berkas yang berubah, hasil pengujian, dan masalah yang belum terselesaikan.