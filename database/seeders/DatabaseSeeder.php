<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedPages();
        $programs = $this->seedStudyPrograms();
        $this->seedHeroSlides();
        $this->seedPosts();
        $this->seedFacilities();
        $this->seedTestimonials();
        $this->seedSiteLinks();
        $this->seedTeachingMaterials($programs);
    }

    private function seedUsers(): void
    {
        $adminEmail = config('portal.admin.email');
        $adminPassword = config('portal.admin.password');
        $editorEmail = config('portal.editor.email');
        $editorPassword = config('portal.editor.password');

        if (! is_string($adminEmail) || ! filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || ! is_string($adminPassword) || $adminPassword === '') {
            throw new RuntimeException('Set a valid ADMIN_EMAIL and ADMIN_PASSWORD in .env before running the database seeder.');
        }

        if (! is_string($editorEmail) || ! filter_var($editorEmail, FILTER_VALIDATE_EMAIL) || ! is_string($editorPassword) || $editorPassword === '') {
            throw new RuntimeException('Set a valid EDITOR_EMAIL and EDITOR_PASSWORD in .env before running the database seeder.');
        }

        if (mb_strtolower($adminEmail) === mb_strtolower($editorEmail)) {
            throw new RuntimeException('ADMIN_EMAIL and EDITOR_EMAIL must be different accounts.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            ['name' => 'Administrator', 'password' => $adminPassword, 'role' => 'admin', 'email_verified_at' => now()],
        );

        User::updateOrCreate(
            ['email' => $editorEmail],
            ['name' => 'Editor Kampus', 'password' => $editorPassword, 'role' => 'editor', 'email_verified_at' => now()],
        );
    }

    private function seedPages(): void
    {
        $pages = [
            'welcome' => [
                'title' => 'Sambutan Rektor',
                'content' => [
                    'heading' => 'Transformasi pendidikan dimulai dari pengetahuan yang dibagikan.',
                    'body' => 'Universitas Pendidikan berkomitmen menghadirkan ekosistem akademik yang terbuka, kolaboratif, dan tanggap terhadap perkembangan pendidikan.',
                    'author' => 'Prof. Dr. Arman Setiawan, M.Pd.',
                    'position' => 'Rektor Universitas Pendidikan',
                ],
            ],
            'vision-mission' => [
                'title' => 'Visi, Misi, dan Tujuan',
                'content' => [
                    'vision' => 'Menjadi universitas pendidikan yang unggul, berkarakter, dan berkontribusi bagi kemajuan pendidikan Indonesia.',
                    'mission' => [
                        'Menyelenggarakan pendidikan bermutu untuk menghasilkan pendidik profesional.',
                        'Mengembangkan penelitian inovatif di bidang pembelajaran.',
                        'Melaksanakan pengabdian kepada masyarakat melalui kolaborasi.',
                        'Membangun tata kelola yang terbuka, inklusif, dan berkelanjutan.',
                    ],
                    'goals' => [
                        'Menghasilkan lulusan yang kompeten dan adaptif.',
                        'Meningkatkan mutu penelitian pendidikan.',
                        'Memperluas kemitraan pendidikan.',
                        'Mewujudkan layanan akademik yang unggul.',
                    ],
                ],
            ],
        ];

        foreach ($pages as $pageKey => $page) {
            Page::updateOrCreate(['page_key' => $pageKey], [
                ...$page,
                'is_published' => true,
            ]);
        }
    }

    /** @return array<string, StudyProgram> */
    private function seedStudyPrograms(): array
    {
        $records = [
            ['teknologi-pendidikan', 'Teknologi Pendidikan', 'S1', 'Fakultas Ilmu Pendidikan', 'Merancang pengalaman belajar dan media pembelajaran yang bermakna dengan dukungan teknologi.', 'Unggul'],
            ['pendidikan-matematika', 'Pendidikan Matematika', 'S1', 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'Membentuk pendidik matematika yang kreatif, reflektif, dan siap menghadapi kelas masa depan.', 'Unggul'],
            ['pendidikan-guru-sekolah-dasar', 'Pendidikan Guru Sekolah Dasar', 'S1', 'Fakultas Ilmu Pendidikan', 'Menyiapkan guru sekolah dasar yang inspiratif dan menguasai pembelajaran lintas bidang.', 'A'],
            ['pendidikan-bahasa-indonesia', 'Pendidikan Bahasa Indonesia', 'S1', 'Fakultas Bahasa dan Seni', 'Mengembangkan pengajar bahasa dan sastra yang mampu merawat literasi di berbagai ruang.', 'Unggul'],
            ['pendidikan-biologi', 'Pendidikan Biologi', 'S1', 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'Menghubungkan ilmu biologi, pembelajaran berbasis penyelidikan, dan kepedulian lingkungan.', 'A'],
            ['pendidikan-luar-biasa', 'Pendidikan Luar Biasa', 'S1', 'Fakultas Ilmu Pendidikan', 'Membangun praktik pendidikan inklusif yang menghargai potensi setiap peserta didik.', 'A'],
        ];

        $programs = [];

        foreach ($records as $sortOrder => [$slug, $name, $degree, $faculty, $description, $accreditation]) {
            $programs[$slug] = StudyProgram::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'degree' => $degree,
                'faculty' => $faculty,
                'description' => $description,
                'accreditation' => $accreditation,
                'sort_order' => $sortOrder + 1,
                'is_published' => true,
            ]);
        }

        return $programs;
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            ['Tahun Akademik 2026/2027', 'Mencetak Pendidik Unggul, Menginspirasi Masa Depan', 'Bersama membangun pendidikan yang inklusif, inovatif, dan berdaya saing melalui ekosistem akademik yang terbuka.', 'Buka Repositori', '/repositori-perangkat-ajar', 'Lihat Program Studi', '/program-studi'],
            ['Belajar · Bertumbuh · Berdampak', 'Ruang Tumbuh bagi Para Penggerak Pendidikan', 'Temukan program studi, fasilitas, dan komunitas kampus yang mendukung perjalanan belajar Anda.', 'Jelajahi Program', '/program-studi', 'Kenali Kampus', '/profil'],
            ['Repositori Perangkat Ajar', 'Berbagi Pengetahuan, Memajukan Pembelajaran', 'Jelajahi RPS, modul, bahan tayang, dan lembar kerja pilihan dari seluruh program studi.', 'Jelajahi Perangkat Ajar', '/repositori-perangkat-ajar', 'Berita Kampus', '/berita'],
        ];

        foreach ($slides as $sortOrder => [$eyebrow, $title, $description, $primaryLabel, $primaryUrl, $secondaryLabel, $secondaryUrl]) {
            HeroSlide::updateOrCreate(['sort_order' => $sortOrder + 1], [
                'eyebrow' => $eyebrow,
                'title' => $title,
                'description' => $description,
                'image_path' => 'images/hero-campus.jpg',
                'primary_cta_label' => $primaryLabel,
                'primary_cta_url' => $primaryUrl,
                'secondary_cta_label' => $secondaryLabel,
                'secondary_cta_url' => $secondaryUrl,
                'is_published' => true,
            ]);
        }
    }

    private function seedPosts(): void
    {
        $records = [
            ['simposium-nasional-perangkat-ajar-digital', 'Universitas Pendidikan Gelar Simposium Nasional Perangkat Ajar Digital', 'Berita', 'Humas Universitas', 'Dosen dan praktisi pendidikan bertemu untuk merumuskan praktik baik pengembangan perangkat ajar terbuka.', 'Simposium ini menjadi ruang berbagi gagasan tentang pembelajaran yang relevan dan mudah diakses. Rangkaian kegiatan mencakup diskusi kurikulum, lokakarya produksi bahan ajar, serta pertukaran praktik baik antarprogram studi dan mitra sekolah.', 'images/berita-simposium.jpg'],
            ['mahasiswa-raih-prestasi-inovasi-pembelajaran', 'Mahasiswa Raih Prestasi di Ajang Inovasi Pembelajaran', 'Berita', 'Humas Universitas', 'Tim mahasiswa mengembangkan media belajar interaktif yang mendukung pengalaman belajar inklusif.', 'Tim mahasiswa lintas program studi meraih penghargaan melalui karya media belajar interaktif yang dirancang bersama pendidik dan peserta didik.', null],
            ['kuliah-umum-pendidikan-inklusif', 'Kuliah Umum Mengajak Calon Pendidik Merancang Kelas Inklusif', 'Berita', 'Biro Akademik', 'Pakar pendidikan berbagi pendekatan praktis untuk memastikan setiap peserta didik dapat berpartisipasi.', 'Kuliah umum membahas strategi merancang pembelajaran yang responsif terhadap keragaman kebutuhan peserta didik.', null],
            ['jadwal-registrasi-semester-genap', 'Jadwal Registrasi Akademik Semester Genap 2026/2027', 'Pengumuman', 'Biro Akademik', 'Mahasiswa dapat mencermati jadwal registrasi dan konsultasi rencana studi melalui layanan akademik.', 'Registrasi akademik semester genap tahun akademik 2026/2027 dilaksanakan sesuai jadwal fakultas. Mahasiswa diminta berkonsultasi dengan dosen pembimbing akademik sebelum menyusun rencana studi.', null],
            ['pendaftaran-relawan-mitra-mengajar', 'Pendaftaran Relawan Program Mitra Mengajar Dibuka', 'Pengumuman', 'Direktorat Kemahasiswaan', 'Mahasiswa dapat bergabung dalam kegiatan pendampingan literasi dan numerasi di sekolah mitra.', 'Universitas membuka pendaftaran relawan untuk mendukung program pendampingan belajar di sekolah mitra. Informasi persyaratan dan jadwal tersedia melalui Direktorat Kemahasiswaan.', null],
            ['pemeliharaan-perpustakaan-digital', 'Informasi Pemeliharaan Layanan Perpustakaan Digital', 'Pengumuman', 'UPT Perpustakaan', 'Sejumlah layanan digital akan menjalani pemeliharaan berkala pada akhir pekan.', 'Pemeliharaan berkala dilakukan untuk meningkatkan kinerja layanan perpustakaan digital. Layanan luring di perpustakaan pusat tetap beroperasi seperti biasa.', null],
        ];

        foreach ($records as $index => [$slug, $title, $type, $author, $excerpt, $body, $imagePath]) {
            Post::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'type' => $type,
                'author_name' => $author,
                'excerpt' => $excerpt,
                'body' => $body,
                'image_path' => $imagePath,
                'published_at' => now()->subDays($index),
                'is_published' => true,
            ]);
        }
    }

    private function seedFacilities(): void
    {
        $records = [
            ['laboratorium-microteaching', 'Laboratorium Microteaching & Media Digital', 'Pembelajaran', 'Ruang praktik mengajar dengan studio rekam, papan tulis interaktif, dan perangkat produksi konten pembelajaran.', 'Gedung Pendidikan', 'images/fasilitas-microteaching.jpg'],
            ['perpustakaan-pusat', 'Perpustakaan Pusat & Ruang Riset Terbuka', 'Literasi & Riset', 'Koleksi referensi pendidikan, akses jurnal ilmiah, ruang kolaborasi, dan area belajar yang nyaman.', 'Kampus Utama', 'images/fasilitas-perpustakaan.jpg'],
            ['pusat-sumber-belajar-digital', 'Pusat Sumber Belajar Digital', 'Teknologi', 'Layanan produksi media dan konsultasi teknologi pembelajaran untuk dosen dan mahasiswa.', 'Gedung Rektorat', null],
            ['ruang-kolaborasi-mahasiswa', 'Ruang Kolaborasi Mahasiswa', 'Kehidupan Kampus', 'Ruang bersama untuk diskusi, kegiatan organisasi, dan pengembangan gagasan lintas program studi.', 'Student Center', null],
        ];

        foreach ($records as $sortOrder => [$slug, $name, $category, $description, $location, $imagePath]) {
            Facility::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'location' => $location,
                'image_path' => $imagePath,
                'sort_order' => $sortOrder + 1,
                'is_published' => true,
            ]);
        }
    }

    private function seedTestimonials(): void
    {
        $records = [
            ['Kampus ini memberi ruang bagi saya untuk bereksperimen dan belajar dari praktik pendidikan yang nyata.', 'Alya Putri', 'Mahasiswa Teknologi Pendidikan, 2024'],
            ['Kolaborasi dosen dan sekolah mitra membuat ilmu yang kami pelajari terasa dekat dengan kebutuhan kelas.', 'Rizky Maulana', 'Alumni Pendidikan Matematika, 2022'],
            ['Repositori perangkat ajar membantu saya menemukan inspirasi dan berbagi bahan belajar dengan rekan pendidik.', 'Dewi Anggraini', 'Guru Sekolah Mitra'],
        ];

        foreach ($records as $sortOrder => [$quote, $authorName, $authorRole]) {
            Testimonial::updateOrCreate(['author_name' => $authorName], [
                'quote' => $quote,
                'author_role' => $authorRole,
                'avatar_path' => null,
                'sort_order' => $sortOrder + 1,
                'is_published' => true,
            ]);
        }
    }

    private function seedSiteLinks(): void
    {
        $records = [
            ['Profil Universitas', '/profil', 'Jelajahi'],
            ['Program Studi', '/program-studi', 'Jelajahi'],
            ['Berita & Pengumuman', '/berita', 'Jelajahi'],
            ['Repositori Perangkat Ajar', '/repositori-perangkat-ajar', 'Akademik'],
        ];

        foreach ($records as $sortOrder => [$label, $url, $groupName]) {
            SiteLink::updateOrCreate(['label' => $label], [
                'url' => $url,
                'group_name' => $groupName,
                'sort_order' => $sortOrder + 1,
                'is_published' => true,
            ]);
        }
    }

    /** @param array<string, StudyProgram> $programs */
    private function seedTeachingMaterials(array $programs): void
    {
        $disk = Storage::disk(config('filesystems.default'));
        $filePath = 'teaching-materials/contoh-perangkat-ajar.pdf';
        $fileContents = $this->samplePdf();

        try {
            $fileExists = $disk->exists($filePath);
        } catch (Throwable $exception) {
            Log::error('Gagal memeriksa berkas contoh seeder di storage.', [
                'disk' => config('filesystems.default'),
                'path' => $filePath,
                'exception_message' => $exception->getMessage(),
                'exception' => $exception,
            ]);

            throw $exception;
        }

        if (! $fileExists) {
            try {
                $stored = $disk->put($filePath, $fileContents);
            } catch (Throwable $exception) {
                Log::error('Gagal menyimpan berkas contoh seeder ke storage.', [
                    'disk' => config('filesystems.default'),
                    'path' => $filePath,
                    'exception_message' => $exception->getMessage(),
                    'exception' => $exception,
                ]);

                throw $exception;
            }

            if (! $stored) {
                $exception = new RuntimeException('Gagal menyimpan berkas contoh seeder ke storage.');
                Log::error($exception->getMessage(), [
                    'disk' => config('filesystems.default'),
                    'path' => $filePath,
                ]);

                throw $exception;
            }
        }

        $records = [
            ['rps-pedagogi-digital', 'Rencana Pembelajaran Semester: Pedagogi Digital', 'RPS', 'teknologi-pendidikan', 'Dr. Ratna Kusuma, M.Pd.', 'Pedagogi Digital', '2,4 MB', 1_240],
            ['modul-desain-pembelajaran', 'Modul Desain Pembelajaran Berpusat pada Mahasiswa', 'Modul', 'teknologi-pendidikan', 'Dr. Ratna Kusuma, M.Pd.', 'Desain Pembelajaran', '3,1 MB', 986],
            ['bahan-tayang-literasi-numerasi', 'Bahan Tayang Literasi dan Numerasi untuk Sekolah Dasar', 'Bahan Tayang', 'pendidikan-guru-sekolah-dasar', 'Maya Puspitasari, M.Pd.', 'Pembelajaran Literasi SD', '5,8 MB', 824],
            ['lembar-kerja-eksplorasi-pecahan', 'Lembar Kerja Eksplorasi Pecahan dan Pengukuran', 'Lembar Kerja', 'pendidikan-matematika', 'Dr. Bima Prasetyo, M.Si.', 'Pembelajaran Matematika SD', '1,6 MB', 702],
            ['rps-evaluasi-pembelajaran', 'RPS Evaluasi Pembelajaran dan Asesmen Formatif', 'RPS', 'pendidikan-matematika', 'Dr. Bima Prasetyo, M.Si.', 'Evaluasi Pembelajaran', '2,1 MB', 654],
            ['modul-pembelajaran-inklusif', 'Modul Praktik Pembelajaran Inklusif', 'Modul', 'pendidikan-luar-biasa', 'Nadia Rahma, M.Pd.', 'Pendidikan Inklusif', '3,7 MB', 613],
            ['bahan-tayang-biologi-sel', 'Bahan Tayang Biologi Sel dan Organisasi Kehidupan', 'Bahan Tayang', 'pendidikan-biologi', 'Dr. Arif Wicaksono, M.Si.', 'Biologi Sel', '6,2 MB', 578],
            ['lembar-kerja-menulis-kreatif', 'Lembar Kerja Menulis Kreatif Berbasis Cerita Rakyat', 'Lembar Kerja', 'pendidikan-bahasa-indonesia', 'Siti Nurfadilah, M.Pd.', 'Keterampilan Menulis', '1,8 MB', 531],
            ['rps-media-pembelajaran', 'RPS Pengembangan Media Pembelajaran Interaktif', 'RPS', 'teknologi-pendidikan', 'Dimas Aditya, M.Pd.', 'Media Pembelajaran', '2,7 MB', 495],
            ['modul-statistika-pendidikan', 'Modul Pengantar Statistika untuk Pendidikan', 'Modul', 'pendidikan-matematika', 'Dr. Bima Prasetyo, M.Si.', 'Statistika Pendidikan', '4,0 MB', 467],
            ['bahan-tayang-sastra-anak', 'Bahan Tayang Sastra Anak dan Literasi Kritis', 'Bahan Tayang', 'pendidikan-bahasa-indonesia', 'Siti Nurfadilah, M.Pd.', 'Sastra Anak', '4,6 MB', 420],
            ['lembar-kerja-observasi-tumbuhan', 'Lembar Kerja Observasi Keanekaragaman Tumbuhan', 'Lembar Kerja', 'pendidikan-biologi', 'Dr. Arif Wicaksono, M.Si.', 'Keanekaragaman Hayati', '2,0 MB', 386],
        ];

        foreach ($records as $index => [$slug, $title, $category, $programSlug, $author, $course, $humanSize, $downloadCount]) {
            $program = $programs[$programSlug];
            $size = (int) round((float) str_replace(',', '.', $humanSize) * 1_000_000);

            TeachingMaterial::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'category' => $category,
                'study_program_id' => $program->id,
                'author_name' => $author,
                'description' => $title.' disusun sebagai bahan pendukung mata kuliah '.$course.' pada Program Studi '.$program->name.'. Dokumen ini membantu dosen dan mahasiswa merancang kegiatan belajar yang terarah.',
                'file_path' => $filePath,
                'file_size' => $size,
                'file_type' => 'PDF',
                'cover_path' => null,
                'download_count' => $downloadCount,
                'is_published' => true,
            ]);
        }
    }

    private function samplePdf(): string
    {
        $stream = "BT\n/F1 18 Tf\n50 760 Td\n(Contoh Perangkat Ajar - Universitas Pendidikan) Tj\n0 -32 Td\n/F1 11 Tf\n(File demonstrasi untuk data seeder.) Tj\nET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";
    }
}
