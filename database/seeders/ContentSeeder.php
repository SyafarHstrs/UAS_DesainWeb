<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\Seminar;
use App\Models\Setting;
use App\Models\User;
use App\Support\PublicData;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->first();

        $this->seedPrograms();
        $this->seedFacilities();
        $this->seedNews($creator);
        $this->seedSeminars($creator);
        $this->seedAnnouncements($creator);
        $this->seedSettings();
    }

    private function seedPrograms(): void
    {
        foreach (PublicData::programs() as $program) {
            Program::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'degree_level' => $program['degree_level'],
                    'description' => $program['excerpt'],
                    'content' => $program['description'],
                    'image' => $program['image'],
                    'status' => Program::STATUS_PUBLISHED,
                    'duration' => $program['duration'],
                    'graduate_title' => $program['graduate_title'],
                    'objectives' => $program['objectives'],
                    'graduate_profiles' => $program['graduate_profiles'],
                    'curriculum' => $program['curriculum'],
                ]
            );
        }
    }

    private function seedFacilities(): void
    {
        foreach (PublicData::facilities() as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'category' => $facility['category'],
                    'description' => $facility['description'],
                    'image' => $facility['image'],
                ]
            );
        }
    }

    private function seedNews(?User $creator): void
    {
        $datesBySlug = [
            'penguatan-ekosistem-publikasi-ilmiah-mahasiswa-doktoral' => '2026-05-10 09:00:00',
            'panduan-penyusunan-proposal-tesis-disertasi' => '2026-05-04 09:00:00',
            'kolaborasi-laboratorium-terpadu-lintas-fakultas' => '2026-04-28 09:00:00',
            'forum-diskusi-mahasiswa-magister-doktor' => '2026-04-20 09:00:00',
            'klinik-penulisan-artikel-ilmiah-mahasiswa-magister' => '2026-04-12 09:00:00',
            'lokakarya-metodologi-riset-kualitatif' => '2026-04-05 09:00:00',
        ];

        foreach (PublicData::news() as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'content' => implode("\n\n", $item['content']),
                    'featured_image' => $item['image'],
                    'status' => News::STATUS_PUBLISHED,
                    'published_at' => $datesBySlug[$item['slug']] ?? now(),
                    'created_by' => $creator?->id,
                ]
            );
        }
    }

    private function seedSeminars(?User $creator): void
    {
        $seminars = [
            [
                'title' => 'Kolokium Riset Transisi Energi & Kebijakan Publik',
                'slug' => 'kolokium-riset-transisi-energi-kebijakan-publik',
                'category' => 'Kolokium Riset',
                'speaker' => 'Kelompok Riset Kebijakan Publik Arunika Pascasarjana',
                'degree_level' => 'S2 & S3',
                'event_date' => '2026-05-18',
                'event_time' => '09:00:00',
                'event_end_time' => '12:00:00',
                'location' => 'Auditorium Utama Arunika',
                'description' => 'Kolokium akademik yang mempertemukan kandidat magister, mahasiswa doktoral, serta dosen peneliti untuk membedah tantangan transisi energi dari perspektif tata kelola, ekonomi sumber daya, dan inovasi teknologi.',
                'content' => "Kolokium akademik ini mempertemukan kandidat magister, mahasiswa doktoral, serta dosen peneliti untuk membedah tantangan transisi energi dari perspektif tata kelola, ekonomi sumber daya, dan inovasi teknologi.\n\nTerbuka bagi mahasiswa aktif S2/S3 dan akademisi eksternal. Tersedia sertifikat partisipasi akademik elektronik.",
                'image' => 'images/design/auditorium.jpg',
            ],
            [
                'title' => 'Metodologi Riset Kualitatif Lanjut untuk Disertasi',
                'slug' => 'metodologi-riset-kualitatif-lanjut-disertasi',
                'category' => 'Seminar Metodologi',
                'speaker' => 'Kelompok Kajian Metodologi Riset Arunika Pascasarjana',
                'degree_level' => 'S3',
                'event_date' => '2026-05-24',
                'event_time' => '13:30:00',
                'event_end_time' => '16:00:00',
                'location' => 'Ruang Seminar Lt. 3',
                'description' => 'Penguatan metodologi riset kualitatif tingkat lanjut bagi kandidat doktor yang sedang menyusun disertasi.',
                'content' => "Sesi ini membahas perancangan instrumen, teknik pengumpulan data, serta analisis data kualitatif yang sistematis dan beretika bagi kandidat doktor.\n\nTerbuka bagi mahasiswa aktif S2/S3 dan akademisi eksternal.",
                'image' => 'images/design/news-featured.jpg',
            ],
            [
                'title' => 'Simposium Inovasi Sistem Cerdas & Etika Data',
                'slug' => 'simposium-inovasi-sistem-cerdas-etika-data',
                'category' => 'Simposium',
                'speaker' => 'Kelompok Riset Sistem Cerdas dan Etika Data Arunika Pascasarjana',
                'degree_level' => 'S2',
                'event_date' => '2026-06-02',
                'event_time' => '10:00:00',
                'event_end_time' => '12:00:00',
                'location' => 'Aula Pascasarjana',
                'description' => 'Diskusi akademik mengenai inovasi sistem cerdas dan tata kelola etika data dalam riset institusional.',
                'content' => "Simposium ini mempertemukan peneliti lintas program studi untuk mendiskusikan inovasi sistem cerdas beserta implikasi etika pengolahan datanya.\n\nTerbuka bagi mahasiswa aktif S2/S3 dan akademisi eksternal.",
                'image' => 'images/design/laboratory.jpg',
            ],
        ];

        foreach ($seminars as $seminar) {
            Seminar::query()->updateOrCreate(
                ['slug' => $seminar['slug']],
                $seminar + [
                    'registration_url' => route('contact.show'),
                    'status' => Seminar::STATUS_PUBLISHED,
                    'created_by' => $creator?->id,
                ]
            );
        }
    }

    private function seedAnnouncements(?User $creator): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Pendaftaran Ujian Kualifikasi Doktor (S3) Semester Genap',
                'slug' => 'jadwal-pendaftaran-ujian-kualifikasi-doktor-s3',
                'category' => 'Akademik',
                'is_priority' => true,
                'published_at' => '2026-05-15 09:00:00',
                'content' => "Diberitahukan kepada seluruh mahasiswa Program Doktor (S3) Arunika Pascasarjana yang telah memenuhi syarat SKS dan persetujuan promotor bahwa pendaftaran Ujian Kualifikasi telah dibuka.\n\nMohon melampirkan naskah ringkasan proposal disertasi dan surat persetujuan tim promotor melalui sekretariat akademik sebelum batas waktu yang ditetapkan.",
            ],
            [
                'title' => 'Perpanjangan Batas Unggah Proposal Hibah Riset Pascasarjana',
                'slug' => 'perpanjangan-batas-unggah-proposal-hibah-riset',
                'category' => 'Beasiswa & Hibah',
                'is_priority' => false,
                'published_at' => '2026-05-08 09:00:00',
                'content' => 'Batas waktu pengunggahan proposal Hibah Riset Pascasarjana diperpanjang sesuai keputusan sekretariat akademik. Mahasiswa dimohon memperhatikan jadwal terbaru pada laman pengumuman resmi.',
            ],
            [
                'title' => 'Kalender Akademik & Registrasi Ulang Mahasiswa Aktif',
                'slug' => 'kalender-akademik-registrasi-ulang-mahasiswa-aktif',
                'category' => 'Akademik',
                'is_priority' => false,
                'published_at' => '2026-05-01 09:00:00',
                'content' => 'Kalender akademik semester berjalan dan ketentuan registrasi ulang bagi mahasiswa aktif Magister (S2) dan Doktor (S3) dapat dilihat pada pengumuman ini.',
            ],
            [
                'title' => 'Pembaruan Layanan Perpustakaan Riset & Akses Jurnal',
                'slug' => 'pembaruan-layanan-perpustakaan-riset-akses-jurnal',
                'category' => 'Administrasi',
                'is_priority' => false,
                'published_at' => '2026-04-22 09:00:00',
                'content' => 'Perpustakaan Pascasarjana memperbarui layanan akses jurnal internasional dan ruang diskusi kelompok kecil bagi mahasiswa S2 dan S3.',
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                $announcement + [
                    'attachment' => null,
                    'status' => Announcement::STATUS_PUBLISHED,
                    'created_by' => $creator?->id,
                ]
            );
        }
    }

    private function seedSettings(): void
    {
        $profile = PublicData::profile();

        $profileSettings = [
            'hero_image' => $profile['hero_image'],
            'hero_image_alt' => $profile['hero_image_alt'],
            'introduction_title' => $profile['introduction_title'],
            'introduction_texts' => $profile['introduction_texts'],
            'history' => $profile['history'],
            'vision' => $profile['vision'],
            'values' => $profile['values'],
            'leadership' => $profile['leadership'],
            'gallery' => $profile['gallery'],
        ];

        foreach ($profileSettings as $key => $value) {
            Setting::setValue('profile', $key, $value);
        }

        $contactSettings = [
            'address' => 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)',
            'email' => 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak',
            'phone' => 'Layanan informasi akademik melalui formulir kontak',
            'map_label' => 'Peta lokasi kampus dapat dimintakan melalui sekretariat akademik Arunika Pascasarjana.',
        ];

        foreach ($contactSettings as $key => $value) {
            Setting::setValue('contact', $key, $value);
        }
    }
}
