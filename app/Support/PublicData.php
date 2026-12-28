<?php

namespace App\Support;

/**
 * Data contoh terstruktur untuk halaman publik.
 *
 * Kunci field mengikuti rancangan tabel pada docs/PRD.md bagian 6
 * (programs, news, facilities) agar nanti dapat diganti dengan model
 * Eloquent tanpa mengubah Blade. Informasi resmi yang belum tersedia
 * ditulis secara netral sebagai gambaran peran dan layanan akademik,
 * tanpa membuat klaim faktual baru.
 */
class PublicData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function heroSlides(): array
    {
        return [
            [
                'badge' => 'Pascasarjana S2 dan S3 · Ideas in Motion',
                'title' => 'Masa Depan Dimulai dari Gagasan Besar.',
                'text' => 'Arunika Pascasarjana menghadirkan ekosistem riset multidisiplin, kolaborasi akademik tingkat lanjut, serta bimbingan ilmiah yang berdampak bagi masyarakat dan peradaban.',
                'image' => 'images/design/campus.jpg',
                'image_alt' => 'Arsitektur kampus Arunika Pascasarjana',
                'cta_primary_label' => 'Jelajahi Program Studi',
                'cta_primary_url' => '/program-studi',
                'cta_secondary_label' => 'Agenda Seminar',
                'cta_secondary_url' => '#seminar-unggulan',
                'card_label' => 'Penerimaan Mahasiswa Baru',
                'card_text' => 'Gelombang Akademik Berikutnya Telah Dibuka',
            ],
            [
                'badge' => 'Riset Multidisiplin',
                'title' => 'Riset Berdampak untuk Masyarakat.',
                'text' => 'Fokus pada riset orisinal lintas disiplin yang menjawab tantangan sosial, teknologi, dan kebijakan melalui kolaborasi peneliti, praktisi, dan pemangku kepentingan.',
                'image' => 'images/design/laboratory.jpg',
                'image_alt' => 'Kegiatan riset laboratorium pascasarjana',
                'cta_primary_label' => 'Jelajahi Program Studi',
                'cta_primary_url' => '/program-studi',
                'cta_secondary_label' => 'Agenda Seminar',
                'cta_secondary_url' => '#seminar-unggulan',
                'card_label' => 'Kolaborasi Riset',
                'card_text' => 'Jejaring Peneliti dan Pusat Kajian Strategis',
            ],
            [
                'badge' => 'Magister (S2) & Doktor (S3)',
                'title' => 'Kembangkan Pengetahuan, Ciptakan Dampak.',
                'text' => 'Lingkungan belajar yang kritis, kolaboratif, dan berstandar ilmiah tinggi bagi calon peneliti, akademisi, dan praktisi profesional.',
                'image' => 'images/design/discussion.jpg',
                'image_alt' => 'Mahasiswa pascasarjana berdiskusi bersama dosen di lingkungan kampus',
                'cta_primary_label' => 'Jelajahi Program Studi',
                'cta_primary_url' => '/program-studi',
                'cta_secondary_label' => 'Agenda Seminar',
                'cta_secondary_url' => '#seminar-unggulan',
                'card_label' => 'Program Magister & Doktor',
                'card_text' => 'Pilihan Program Studi S2 dan S3 Arunika',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function programs(): array
    {
        return [
            [
                'name' => 'Magister Studi Kebijakan',
                'slug' => 'magister-studi-kebijakan',
                'degree_level' => 'S2',
                'degree_label' => 'Magister (S2)',
                'excerpt' => 'Fokus pada analisis kebijakan publik, tata kelola pemerintahan, dan pembangunan berkelanjutan.',
                'home_excerpt' => 'Pendekatan interdisipliner untuk merumuskan solusi kebijakan publik dan tata kelola institusi modern.',
                'home_meta' => 'Reguler & Riset',
                'image' => 'images/design/library.jpg',
                'image_alt' => 'Diskusi mahasiswa pascasarjana di perpustakaan',
                'duration' => '4 Semester',
                'status_label' => 'Program Pascasarjana',
                'study_mode' => 'Reguler & Riset',
                'graduate_title' => 'Magister',
                'description' => 'Program Magister (S2) yang membekali mahasiswa dengan landasan teori mutakhir dan metodologi riset yang kuat untuk memecahkan persoalan kebijakan publik kontemporer di tingkat nasional maupun global.',
                'objectives' => [
                    'Menguasai kerangka analisis kebijakan dan tata kelola institusi berbasis bukti.',
                    'Menghasilkan karya tulis ilmiah atau tesis yang terpublikasi.',
                    'Mampu memimpin proyek riset dan pengambilan keputusan strategis.',
                ],
                'graduate_profiles' => [
                    ['title' => 'Peneliti & Akademisi', 'text' => 'Berperan di lembaga riset, perguruan tinggi, dan pusat kajian strategis.'],
                    ['title' => 'Analis & Konsultan Kebijakan', 'text' => 'Merancang dan mengevaluasi program institusional berbasis data.'],
                ],
                'curriculum' => [
                    ['semester' => 'Semester 1', 'focus' => 'Landasan Teori & Filsafat Ilmu', 'sks' => '12 SKS'],
                    ['semester' => 'Semester 2', 'focus' => 'Metodologi Riset & Mata Kuliah Konsentrasi', 'sks' => '12 SKS'],
                    ['semester' => 'Semester 3–4', 'focus' => 'Seminar Proposal, Riset Mandiri & Tesis', 'sks' => '14 SKS'],
                ],
            ],
            [
                'name' => 'Magister Rekayasa Sistem',
                'slug' => 'magister-rekayasa-sistem',
                'degree_level' => 'S2',
                'degree_label' => 'Magister (S2)',
                'excerpt' => 'Memadukan riset teknologi informasi, optimasi sistem, dan transformasi digital institusional.',
                'home_excerpt' => 'Kurikulum berbasis inovasi teknologi dan rekayasa sistem berkelanjutan untuk pemimpin industri dan akademisi.',
                'home_meta' => 'Berbasis Proyek',
                'image' => 'images/design/laboratory.jpg',
                'image_alt' => 'Program Magister Rekayasa di laboratorium riset',
                'duration' => '4 Semester',
                'status_label' => 'Program Pascasarjana',
                'study_mode' => 'Berbasis Proyek',
                'graduate_title' => 'Magister',
                'description' => 'Program Magister (S2) yang memadukan riset teknologi informasi, optimasi sistem, dan transformasi digital untuk menghasilkan solusi rekayasa yang aplikatif dan berkelanjutan.',
                'objectives' => [
                    'Menguasai metodologi rekayasa sistem dan riset teknologi informasi mutakhir.',
                    'Menghasilkan prototipe dan karya tulis ilmiah yang terpublikasi.',
                    'Mampu memimpin transformasi digital institusional berbasis riset.',
                ],
                'graduate_profiles' => [
                    ['title' => 'Peneliti & Akademisi', 'text' => 'Berperan di lembaga riset, perguruan tinggi, dan pusat kajian strategis.'],
                    ['title' => 'Arsitek Sistem & Konsultan Digital', 'text' => 'Merancang dan mengevaluasi sistem teknologi institusional berbasis data.'],
                ],
                'curriculum' => [
                    ['semester' => 'Semester 1', 'focus' => 'Landasan Teori & Filsafat Ilmu', 'sks' => '12 SKS'],
                    ['semester' => 'Semester 2', 'focus' => 'Metodologi Riset & Mata Kuliah Konsentrasi', 'sks' => '12 SKS'],
                    ['semester' => 'Semester 3–4', 'focus' => 'Seminar Proposal, Riset Mandiri & Tesis', 'sks' => '14 SKS'],
                ],
            ],
            [
                'name' => 'Doktor Ilmu Sosial & Humaniora',
                'slug' => 'doktor-ilmu-sosial-humaniora',
                'degree_level' => 'S3',
                'degree_label' => 'Doktor (S3)',
                'excerpt' => 'Program doktoral riset mendalam untuk akademisi dan peneliti senior lintas disiplin.',
                'home_excerpt' => 'Program doktoral berorientasi publikasi ilmiah bereputasi dan pengembangan teori keilmuan mutakhir.',
                'home_meta' => 'By Research',
                'image' => 'images/design/discussion.jpg',
                'image_alt' => 'Program Doktor Ilmu Sosial dalam diskusi akademik',
                'duration' => '6 Semester',
                'status_label' => 'Program Pascasarjana',
                'study_mode' => 'By Research',
                'graduate_title' => 'Doktor',
                'description' => 'Program Doktor (S3) yang menekankan kebaruan ilmiah (novelty), penelitian mandiri tingkat lanjut, dan kontribusi signifikan dalam literatur akademik global.',
                'objectives' => [
                    'Menguasai pengembangan teori dan metodologi riset tingkat lanjut.',
                    'Menghasilkan publikasi ilmiah bereputasi dan kontribusi keilmuan baru.',
                    'Mampu memimpin agenda riset dan pengembangan ilmu pengetahuan.',
                ],
                'graduate_profiles' => [
                    ['title' => 'Akademisi & Peneliti Senior', 'text' => 'Berperan di perguruan tinggi, lembaga riset, dan pusat kajian strategis.'],
                    ['title' => 'Pemimpin Riset & Kebijakan', 'text' => 'Merumuskan arah kebijakan institusional berbasis bukti riset.'],
                ],
                'curriculum' => [
                    ['semester' => 'Semester 1–2', 'focus' => 'Landasan Teori, Filsafat Ilmu & Metodologi Lanjut', 'sks' => '16 SKS'],
                    ['semester' => 'Semester 3–4', 'focus' => 'Riset Mandiri, Publikasi & Seminar Lanjutan', 'sks' => '18 SKS'],
                    ['semester' => 'Semester 5–6', 'focus' => 'Disertasi, Ujian Terbuka & Promosi Doktor', 'sks' => '20 SKS'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function programBySlug(string $slug): ?array
    {
        foreach (self::programs() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function facilities(): array
    {
        return [
            [
                'name' => 'Perpustakaan Pascasarjana & Ruang Baca Tenang',
                'slug' => 'perpustakaan-pascasarjana-ruang-baca-tenang',
                'category' => 'Sumber Belajar',
                'accent' => 'terracotta',
                'description' => 'Menyediakan koleksi referensi ilmiah, ruang diskusi kelompok kecil, serta akses pangkalan data jurnal internasional.',
                'image' => 'images/design/library.jpg',
                'image_alt' => 'Perpustakaan Riset Arunika',
            ],
            [
                'name' => 'Auditorium & Ruang Sidang Terbuka',
                'slug' => 'auditorium-ruang-sidang-terbuka',
                'category' => 'Forum Ilmiah',
                'accent' => 'olive',
                'description' => 'Dirancang untuk penyelenggaraan simposium nasional, kuliah tamu, serta ujian terbuka promosi doktor.',
                'image' => 'images/design/auditorium.jpg',
                'image_alt' => 'Auditorium Utama Arunika',
            ],
            [
                'name' => 'Laboratorium Riset & Komputasi',
                'slug' => 'laboratorium-riset-komputasi',
                'category' => 'Laboratorium',
                'accent' => 'terracotta',
                'description' => 'Fasilitas eksperimen dan pengolahan data penelitian bagi mahasiswa S2 dan S3 lintas program studi.',
                'image' => 'images/design/laboratory.jpg',
                'image_alt' => 'Laboratorium Riset Arunika',
            ],
            [
                'name' => 'Plaza Akademik & Ruang Kerja Peneliti',
                'slug' => 'plaza-akademik-ruang-kerja-peneliti',
                'category' => 'Area Kolaborasi',
                'accent' => 'olive',
                'description' => 'Ruang komunal terbuka yang mendukung pertukaran gagasan antarpeneliti dan mahasiswa pascasarjana.',
                'image' => 'images/design/campus.jpg',
                'image_alt' => 'Lingkungan Kampus Arunika',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function news(): array
    {
        return [
            [
                'title' => 'Penguatan Ekosistem Publikasi Ilmiah Mahasiswa Doktoral',
                'slug' => 'penguatan-ekosistem-publikasi-ilmiah-mahasiswa-doktoral',
                'category' => 'Riset & Inovasi',
                'author' => 'Redaksi Akademik',
                'published_at' => '10 Mei 2026',
                'featured' => true,
                'excerpt' => 'Inisiatif pendampingan penulisan artikel ilmiah dan kolaborasi riset lintas disiplin di lingkungan Arunika Pascasarjana.',
                'image' => 'images/design/news-featured.jpg',
                'image_alt' => 'Berita unggulan Arunika Pascasarjana',
                'content' => [
                    'Arunika Pascasarjana terus memperkuat pendampingan penulisan karya ilmiah bagi mahasiswa jenjang Magister (S2) dan Doktor (S3) melalui klinik manuskrip dan kolaborasi riset lintas disiplin.',
                    'Program pendampingan ini mencakup penyusunan kerangka teori, tinjauan pustaka sistematis, hingga penyesuaian standar etika publikasi ilmiah nasional dan internasional.',
                    'Melalui sinergi antara dosen pembimbing dan kelompok kajian mahasiswa, diharapkan lahir temuan riset yang memberikan kontribusi nyata bagi pengembangan ilmu pengetahuan.',
                ],
            ],
            [
                'title' => 'Panduan Penyusunan Proposal Tesis & Disertasi',
                'slug' => 'panduan-penyusunan-proposal-tesis-disertasi',
                'category' => 'Akademik',
                'author' => 'Redaksi Akademik',
                'published_at' => '04 Mei 2026',
                'featured' => false,
                'excerpt' => 'Panduan penyusunan proposal tesis dan disertasi tahun ini bagi mahasiswa Magister (S2) dan Doktor (S3).',
                'image' => 'images/design/library.jpg',
                'image_alt' => 'Mahasiswa menyusun proposal tesis dan disertasi',
                'content' => [
                    'Arunika Pascasarjana menerbitkan panduan penyusunan proposal tesis dan disertasi bagi mahasiswa Magister (S2) dan Doktor (S3) sebagai acuan penyusunan usulan riset tahun akademik berjalan.',
                    'Panduan ini memuat struktur proposal, sistematika penulisan, serta ketentuan format dan tahapan bimbingan yang berlaku di lingkungan pascasarjana.',
                    'Mahasiswa disarankan berdiskusi dengan dosen pembimbing sejak tahap perumusan gagasan agar proposal yang dihasilkan memenuhi standar ilmiah yang ditetapkan.',
                ],
            ],
            [
                'title' => 'Kolaborasi Laboratorium Terpadu Lintas Fakultas',
                'slug' => 'kolaborasi-laboratorium-terpadu-lintas-fakultas',
                'category' => 'Riset & Inovasi',
                'author' => 'Redaksi Akademik',
                'published_at' => '28 April 2026',
                'featured' => false,
                'excerpt' => 'Laboratorium riset dan komputasi dibuka untuk kolaborasi lintas program studi bagi mahasiswa S2 dan S3.',
                'image' => 'images/design/laboratory.jpg',
                'image_alt' => 'Kolaborasi laboratorium terpadu lintas fakultas',
                'content' => [
                    'Laboratorium Riset & Komputasi Arunika Pascasarjana membuka ruang kolaborasi lintas program studi untuk mendukung riset eksperimen dan pengolahan data penelitian.',
                    'Fasilitas ini dapat dimanfaatkan mahasiswa Magister (S2) dan Doktor (S3) untuk kegiatan eksperimen, analisis data, serta pengembangan prototipe riset terapan.',
                    'Penggunaan fasilitas mengikuti ketentuan akademik dan penjadwalan yang dikoordinasikan melalui pengelola laboratorium.',
                ],
            ],
            [
                'title' => 'Forum Diskusi Mahasiswa Magister & Doktor',
                'slug' => 'forum-diskusi-mahasiswa-magister-doktor',
                'category' => 'Kemahasiswaan',
                'author' => 'Redaksi Akademik',
                'published_at' => '20 April 2026',
                'featured' => false,
                'excerpt' => 'Ruang pertukaran gagasan antarpeneliti dan mahasiswa pascasarjana di Plaza Akademik Arunika.',
                'image' => 'images/design/students.jpg',
                'image_alt' => 'Forum diskusi mahasiswa Magister dan Doktor',
                'content' => [
                    'Mahasiswa Magister (S2) dan Doktor (S3) Arunika Pascasarjana memanfaatkan Plaza Akademik sebagai ruang diskusi dan pertukaran gagasan antarpeneliti.',
                    'Forum ini menjadi wadah berbagi perkembangan riset, mendiskusikan metodologi, serta membangun kolaborasi lintas disiplin.',
                    'Kegiatan diskusi bersifat terbuka bagi seluruh sivitas akademika pascasarjana sesuai jadwal yang disepakati kelompok kajian.',
                ],
            ],
            [
                'title' => 'Klinik Penulisan Artikel Ilmiah untuk Mahasiswa Magister',
                'slug' => 'klinik-penulisan-artikel-ilmiah-mahasiswa-magister',
                'category' => 'Akademik',
                'author' => 'Redaksi Akademik',
                'published_at' => '12 April 2026',
                'featured' => false,
                'excerpt' => 'Pendampingan penulisan dan telaah manuskrip bagi mahasiswa Magister (S2) yang sedang menyiapkan publikasi ilmiah.',
                'image' => 'images/design/discussion.jpg',
                'image_alt' => 'Klinik penulisan artikel ilmiah mahasiswa pascasarjana',
                'content' => [
                    'Arunika Pascasarjana menyelenggarakan klinik penulisan artikel ilmiah bagi mahasiswa Magister (S2) yang sedang menyiapkan manuskrip untuk publikasi.',
                    'Sesi pendampingan mencakup telaah struktur artikel, penajaman kerangka teori, serta penyesuaian dengan standar jurnal ilmiah.',
                    'Mahasiswa membawa draf manuskrip dan berdiskusi langsung dengan dosen pembimbing serta editor pendamping.',
                ],
            ],
            [
                'title' => 'Lokakarya Metodologi Riset Kualitatif',
                'slug' => 'lokakarya-metodologi-riset-kualitatif',
                'category' => 'Kemahasiswaan',
                'author' => 'Redaksi Akademik',
                'published_at' => '05 April 2026',
                'featured' => false,
                'excerpt' => 'Penguatan metodologi riset kualitatif bagi mahasiswa pascasarjana lintas program studi.',
                'image' => 'images/design/campus.jpg',
                'image_alt' => 'Mahasiswa pascasarjana di lingkungan kampus',
                'content' => [
                    'Arunika Pascasarjana menyelenggarakan lokakarya metodologi riset kualitatif bagi mahasiswa Magister (S2) dan Doktor (S3) lintas program studi.',
                    'Lokakarya membahas perancangan instrumen, teknik pengumpulan data, serta analisis data kualitatif yang sistematis dan beretika.',
                    'Kegiatan ini menjadi bagian dari penguatan kapasitas riset mahasiswa sebelum memasuki tahap pengumpulan data lapangan.',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function newsBySlug(string $slug): ?array
    {
        foreach (self::news() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function relatedNews(array $current, int $limit = 2): array
    {
        $sameCategory = array_values(array_filter(
            self::news(),
            fn (array $item) => $item['slug'] !== $current['slug'] && $item['category'] === $current['category']
        ));
        $others = array_values(array_filter(
            self::news(),
            fn (array $item) => $item['slug'] !== $current['slug'] && $item['category'] !== $current['category']
        ));

        return array_slice(array_merge($sameCategory, $others), 0, $limit);
    }

    /**
     * @return array<string, mixed>
     */
    public static function featuredSeminar(): array
    {
        return [
            'title' => 'Kolokium Nasional Riset & Transformasi Kebijakan',
            'description' => 'Forum diskusi akademik bersama peneliti senior dan kandidat doktor membahas metodologi riset lintas disiplin.',
            'date' => '18 Mei 2026',
            'time' => '09:00 – 12:00 WIB',
            'location' => 'Auditorium Utama Arunika',
            'image' => 'images/design/auditorium.jpg',
            'image_alt' => 'Suasana seminar akademik di auditorium Arunika',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function announcements(): array
    {
        return [
            [
                'badge' => 'Prioritas',
                'badge_style' => 'golden',
                'title' => 'Jadwal Pendaftaran Ujian Kualifikasi S3',
                'date' => '15 Mei 2026',
            ],
            [
                'badge' => 'Akademik',
                'badge_style' => 'olive',
                'title' => 'Perpanjangan Batas Unggah Proposal Hibah Riset',
                'date' => '08 Mei 2026',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        return [
            'hero_image' => 'images/design/campus.jpg',
            'hero_image_alt' => 'Arsitektur kampus Arunika Pascasarjana',
            'introduction_title' => 'Pusat Studi Lanjut Berbasis Riset',
            'introduction_texts' => [
                'Arunika Pascasarjana didirikan sebagai ruang intelektual bagi sarjana dan praktisi untuk memperdalam keilmuan pada jenjang Magister (S2) dan Doktor (S3).',
                'Arunika Pascasarjana mengelola pendidikan pascasarjana melalui tata kelola akademik yang menekankan mutu pembelajaran, bimbingan riset, serta pengembangan jejaring keilmuan bagi mahasiswa Magister (S2) dan Doktor (S3).',
            ],
            'history' => [
                [
                    'period' => 'Fase Perintisan',
                    'text' => 'Inisiasi program studi pascasarjana multidisiplin pertama.',
                ],
                [
                    'period' => 'Fase Pengembangan',
                    'text' => 'Pengembangan jenjang Doktor (S3) dan penguatan pusat riset terapan.',
                ],
            ],
            'vision' => 'Menjadi institusi pascasarjana yang unggul dalam pengembangan ilmu pengetahuan, riset berdampak, dan kepemimpinan intelektual yang beretika.',
            'values' => [
                [
                    'title' => 'Riset Berkelanjutan',
                    'text' => 'Mendorong penelitian orisinal yang menjawab tantangan sosial, teknologi, dan kebijakan.',
                    'icon' => 'flask',
                ],
                [
                    'title' => 'Kolaborasi Terbuka',
                    'text' => 'Membangun jejaring antarpeneliti, praktisi, dan pemangku kepentingan.',
                    'icon' => 'users',
                ],
                [
                    'title' => 'Integritas Ilmiah',
                    'text' => 'Menjunjung tinggi etika akademik dan kejujuran dalam setiap publikasi.',
                    'icon' => 'book',
                ],
                [
                    'title' => 'Dampak Nyata',
                    'text' => 'Menghasilkan lulusan Magister dan Doktor yang siap memimpin perubahan.',
                    'icon' => 'globe',
                ],
            ],
            'leadership' => [
                [
                    'role' => 'Direktur Pascasarjana',
                    'name' => 'Pimpinan Arunika Pascasarjana',
                    'description' => 'Bidang Kepemimpinan & Kebijakan Akademik',
                ],
                [
                    'role' => 'Wakil Direktur Bidang Akademik',
                    'name' => 'Unit Akademik Pascasarjana',
                    'description' => 'Kurikulum S2/S3 & Penjaminan Mutu',
                ],
                [
                    'role' => 'Wakil Direktur Bidang Riset',
                    'name' => 'Unit Riset Pascasarjana',
                    'description' => 'Penelitian, Publikasi & Kerja Sama',
                ],
            ],
            'gallery' => [
                [
                    'image' => 'images/design/discussion.jpg',
                    'image_alt' => 'Diskusi mahasiswa pascasarjana',
                ],
                [
                    'image' => 'images/design/auditorium.jpg',
                    'image_alt' => 'Aktivitas akademik di auditorium kampus',
                ],
                [
                    'image' => 'images/design/students.jpg',
                    'image_alt' => 'Mahasiswa pascasarjana beraktivitas di area kampus',
                ],
            ],
        ];
    }
}
