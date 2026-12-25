<?php

namespace App\Http\Controllers;

use App\Models\TeachingMaterial;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortalController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'slides' => [
                [
                    'eyebrow' => 'Tahun Akademik 2026/2027',
                    'title' => 'Mencetak Pendidik Unggul, Menginspirasi Masa Depan',
                    'description' => 'Bersama membangun pendidikan yang inklusif, inovatif, dan berdaya saing melalui ekosistem akademik yang terbuka.',
                ],
                [
                    'eyebrow' => 'Belajar · Bertumbuh · Berdampak',
                    'title' => 'Ruang Tumbuh bagi Para Penggerak Pendidikan',
                    'description' => 'Temukan program studi, fasilitas, dan komunitas kampus yang mendukung perjalanan belajar Anda.',
                ],
                [
                    'eyebrow' => 'Repositori Perangkat Ajar',
                    'title' => 'Berbagi Pengetahuan, Memajukan Pembelajaran',
                    'description' => 'Jelajahi RPS, modul, bahan tayang, dan lembar kerja pilihan dari seluruh program studi.',
                ],
            ],
            'news' => collect($this->posts())->where('type', 'Berita')->take(3),
            'announcements' => collect($this->posts())->where('type', 'Pengumuman')->take(3),
            'programs' => collect($this->samplePrograms())->take(3),
            'facilities' => collect($this->sampleFacilities())->take(2),
            'materials' => collect($this->sampleMaterials())->take(3),
            'testimonials' => $this->testimonials(),
        ]);
    }

    public function profile()
    {
        return view('public.profile', [
            'vision' => 'Menjadi universitas pendidikan yang unggul, berkarakter, dan berkontribusi bagi kemajuan pendidikan Indonesia.',
            'mission' => [
                'Menyelenggarakan pendidikan bermutu untuk menghasilkan pendidik dan tenaga kependidikan yang profesional.',
                'Mengembangkan penelitian inovatif yang menjawab tantangan pembelajaran dan kebutuhan masyarakat.',
                'Melaksanakan pengabdian kepada masyarakat melalui kolaborasi dan praktik pendidikan yang berdampak.',
                'Membangun tata kelola universitas yang terbuka, akuntabel, inklusif, dan berkelanjutan.',
            ],
            'goals' => [
                'Menghasilkan lulusan yang kompeten, adaptif, dan menjunjung tinggi etika profesi.',
                'Meningkatkan mutu dan relevansi penelitian di bidang pendidikan.',
                'Memperluas kemitraan untuk memperkuat ekosistem pendidikan nasional.',
                'Mewujudkan layanan akademik dan tata kelola yang unggul.',
            ],
        ]);
    }

    public function programs()
    {
        return view('public.programs.index', ['programs' => $this->samplePrograms()]);
    }

    public function programDetail(string $slug)
    {
        $program = collect($this->samplePrograms())->firstWhere('slug', $slug);
        abort_if($program === null, 404);

        return view('public.programs.show', ['program' => $program]);
    }

    public function facilities()
    {
        return view('public.facilities', ['facilities' => $this->sampleFacilities()]);
    }

    public function news(Request $request)
    {
        $posts = collect($this->posts());
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('jenis', 'Semua');

        if ($search !== '') {
            $needle = Str::lower($search);
            $posts = $posts->filter(fn (array $post) => Str::contains(Str::lower($post['title'].' '.$post['excerpt']), $needle));
        }

        if (in_array($type, ['Berita', 'Pengumuman'], true)) {
            $posts = $posts->where('type', $type);
        }

        return view('public.news.index', [
            'posts' => $this->paginate($posts->values(), 6),
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function newsDetail(string $slug)
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        return view('public.news.show', [
            'post' => $post,
            'relatedPosts' => collect($this->posts())->where('slug', '!=', $slug)->take(3),
        ]);
    }

    public function materials(Request $request)
    {
        $materials = collect($this->sampleMaterials());
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $program = (string) $request->query('program_studi', 'Semua');

        if ($search !== '') {
            $needle = Str::lower($search);
            $materials = $materials->filter(fn (array $material) => Str::contains(
                Str::lower($material['title'].' '.$material['author'].' '.$material['course']),
                $needle,
            ));
        }

        if (in_array($category, ['RPS', 'Modul', 'Bahan Tayang', 'Lembar Kerja'], true)) {
            $materials = $materials->where('category', $category);
        }

        if ($program !== 'Semua') {
            $materials = $materials->where('program_slug', $program);
        }

        return view('public.materials.index', [
            'materials' => $this->paginate($materials->values(), 9),
            'search' => $search,
            'category' => $category,
            'selectedProgram' => $program,
            'categories' => ['RPS', 'Modul', 'Bahan Tayang', 'Lembar Kerja'],
            'programs' => $this->samplePrograms(),
            'resultCount' => $materials->count(),
        ]);
    }

    public function materialDetail(string $slug)
    {
        $material = collect($this->sampleMaterials())->firstWhere('slug', $slug);
        abort_if($material === null, 404);

        return view('public.materials.show', [
            'material' => $material,
            'relatedMaterials' => collect($this->sampleMaterials())
                ->where('slug', '!=', $slug)
                ->where('program_slug', $material['program_slug'])
                ->take(3),
        ]);
    }

    public function download(string $slug): StreamedResponse
    {
        $storedMaterial = TeachingMaterial::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if ($storedMaterial !== null) {
            $disk = Storage::disk(config('filesystems.default'));
            abort_unless($disk->exists($storedMaterial->file_path), 404);

            $storedMaterial->increment('download_count');

            return $disk->download(
                $storedMaterial->file_path,
                Str::slug($storedMaterial->title).'.'.Str::lower($storedMaterial->file_type),
            );
        }

        $material = collect($this->sampleMaterials())->firstWhere('slug', $slug);
        abort_if($material === null, 404);

        $countKey = 'public_material_downloads.'.$slug;
        session()->put($countKey, (int) session($countKey, 0) + 1);
        $pdf = $this->samplePdf($material['title']);

        return response()->streamDownload(
            static function () use ($pdf): void {
                echo $pdf;
            },
            Str::slug($material['title']).'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }

    private function paginate(Collection $items, int $perPage): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()],
        );
    }

    private function samplePrograms(): array
    {
        return [
            [
                'slug' => 'teknologi-pendidikan',
                'name' => 'Teknologi Pendidikan',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'description' => 'Merancang pengalaman belajar dan media pembelajaran yang bermakna dengan dukungan teknologi.',
                'students' => '1.240+',
                'icon' => '✳',
                'color' => 'blue',
                'accreditation' => 'Unggul',
            ],
            [
                'slug' => 'pendidikan-matematika',
                'name' => 'Pendidikan Matematika',
                'degree' => 'S1',
                'faculty' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
                'description' => 'Membentuk pendidik matematika yang kreatif, reflektif, dan siap menghadapi kelas masa depan.',
                'students' => '980+',
                'icon' => '∑',
                'color' => 'gold',
                'accreditation' => 'Unggul',
            ],
            [
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'name' => 'Pendidikan Guru Sekolah Dasar',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'description' => 'Menyiapkan guru sekolah dasar yang inspiratif, peduli, dan menguasai pembelajaran lintas bidang.',
                'students' => '1.860+',
                'icon' => '✎',
                'color' => 'green',
                'accreditation' => 'A',
            ],
            [
                'slug' => 'pendidikan-bahasa-indonesia',
                'name' => 'Pendidikan Bahasa Indonesia',
                'degree' => 'S1',
                'faculty' => 'Fakultas Bahasa dan Seni',
                'description' => 'Mengembangkan pengajar bahasa dan sastra yang mampu merawat literasi di berbagai ruang.',
                'students' => '870+',
                'icon' => '文',
                'color' => 'rose',
                'accreditation' => 'Unggul',
            ],
            [
                'slug' => 'pendidikan-biologi',
                'name' => 'Pendidikan Biologi',
                'degree' => 'S1',
                'faculty' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
                'description' => 'Menghubungkan ilmu biologi, pembelajaran berbasis penyelidikan, dan kepedulian lingkungan.',
                'students' => '740+',
                'icon' => '❋',
                'color' => 'green',
                'accreditation' => 'A',
            ],
            [
                'slug' => 'pendidikan-luar-biasa',
                'name' => 'Pendidikan Luar Biasa',
                'degree' => 'S1',
                'faculty' => 'Fakultas Ilmu Pendidikan',
                'description' => 'Membangun praktik pendidikan inklusif yang menghargai kebutuhan dan potensi setiap peserta didik.',
                'students' => '520+',
                'icon' => '◎',
                'color' => 'gold',
                'accreditation' => 'A',
            ],
        ];
    }

    private function sampleFacilities(): array
    {
        return [
            [
                'name' => 'Laboratorium Microteaching & Media Digital',
                'category' => 'Pembelajaran',
                'description' => 'Ruang praktik mengajar dengan studio rekam, papan tulis interaktif, dan perangkat produksi konten pembelajaran.',
                'image' => 'images/fasilitas-microteaching.jpg',
                'meta' => '12 ruang praktik · Gedung Pendidikan',
            ],
            [
                'name' => 'Perpustakaan Pusat & Ruang Riset Terbuka',
                'category' => 'Literasi & Riset',
                'description' => 'Koleksi referensi pendidikan, akses jurnal ilmiah, ruang kolaborasi, dan area belajar yang nyaman.',
                'image' => 'images/fasilitas-perpustakaan.jpg',
                'meta' => '120.000+ koleksi · 4 lantai',
            ],
            [
                'name' => 'Pusat Sumber Belajar Digital',
                'category' => 'Teknologi',
                'description' => 'Layanan produksi media dan konsultasi teknologi pembelajaran untuk dosen dan mahasiswa.',
                'image' => null,
                'meta' => 'Layanan Senin–Jumat · Kampus Utama',
            ],
            [
                'name' => 'Ruang Kolaborasi Mahasiswa',
                'category' => 'Kehidupan Kampus',
                'description' => 'Ruang bersama untuk diskusi, kegiatan organisasi, dan pengembangan gagasan lintas program studi.',
                'image' => null,
                'meta' => 'Buka setiap hari · Area Student Center',
            ],
        ];
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'simposium-nasional-perangkat-ajar-digital',
                'title' => 'Universitas Pendidikan Gelar Simposium Nasional Perangkat Ajar Digital',
                'type' => 'Berita',
                'date' => '22 Desember 2026',
                'author' => 'Humas Universitas',
                'excerpt' => 'Dosen dan praktisi pendidikan bertemu untuk merumuskan praktik baik pengembangan perangkat ajar terbuka.',
                'image' => 'images/berita-simposium.jpg',
                'body' => [
                    'Universitas Pendidikan mempertemukan dosen, guru, dan praktisi pendidikan dalam Simposium Nasional Perangkat Ajar Digital. Forum ini menjadi ruang berbagi gagasan tentang pembelajaran yang relevan dan mudah diakses.',
                    'Rangkaian kegiatan mencakup diskusi kurikulum, lokakarya produksi bahan ajar, serta pertukaran praktik baik antarprogram studi dan mitra sekolah.',
                ],
            ],
            [
                'slug' => 'mahasiswa-pendidikan-raih-prestasi-nasional',
                'title' => 'Mahasiswa Universitas Pendidikan Raih Prestasi di Ajang Inovasi Pembelajaran',
                'type' => 'Berita',
                'date' => '18 Desember 2026',
                'author' => 'Humas Universitas',
                'excerpt' => 'Tim mahasiswa mengembangkan media belajar interaktif yang mendukung pengalaman belajar inklusif.',
                'image' => null,
                'body' => [
                    'Tim mahasiswa lintas program studi meraih penghargaan melalui karya media belajar interaktif yang dirancang bersama pendidik dan peserta didik.',
                    'Karya tersebut akan dikembangkan lebih lanjut melalui kolaborasi dengan sekolah mitra dan pusat sumber belajar universitas.',
                ],
            ],
            [
                'slug' => 'kuliah-umum-pendidikan-inklusif',
                'title' => 'Kuliah Umum Mengajak Calon Pendidik Merancang Kelas Inklusif',
                'type' => 'Berita',
                'date' => '12 Desember 2026',
                'author' => 'Biro Akademik',
                'excerpt' => 'Pakar pendidikan berbagi pendekatan praktis untuk memastikan setiap peserta didik dapat berpartisipasi.',
                'image' => null,
                'body' => [
                    'Kuliah umum ini membahas strategi merancang pembelajaran yang responsif terhadap keragaman kebutuhan peserta didik.',
                    'Peserta mengikuti sesi refleksi dan simulasi untuk menerapkan prinsip desain pembelajaran universal di ruang kelas.',
                ],
            ],
            [
                'slug' => 'pengumuman-jadwal-registrasi-semester-genap',
                'title' => 'Jadwal Registrasi Akademik Semester Genap 2026/2027',
                'type' => 'Pengumuman',
                'date' => '10 Desember 2026',
                'author' => 'Biro Akademik',
                'excerpt' => 'Mahasiswa dapat mencermati jadwal registrasi dan konsultasi rencana studi melalui layanan akademik.',
                'image' => null,
                'body' => [
                    'Registrasi akademik semester genap tahun akademik 2026/2027 dilaksanakan sesuai jadwal yang telah ditetapkan universitas.',
                    'Mahasiswa diminta memperhatikan pengumuman fakultas masing-masing dan berkonsultasi dengan dosen pembimbing akademik sebelum menyusun rencana studi.',
                ],
            ],
            [
                'slug' => 'penerimaan-relawan-program-mitra-mengajar',
                'title' => 'Pendaftaran Relawan Program Mitra Mengajar Dibuka',
                'type' => 'Pengumuman',
                'date' => '8 Desember 2026',
                'author' => 'Direktorat Kemahasiswaan',
                'excerpt' => 'Mahasiswa dapat bergabung dalam kegiatan pendampingan literasi dan numerasi di sekolah mitra.',
                'image' => null,
                'body' => [
                    'Universitas membuka pendaftaran relawan untuk mendukung program pendampingan belajar di sekolah mitra.',
                    'Informasi mengenai persyaratan dan jadwal kegiatan tersedia melalui Direktorat Kemahasiswaan.',
                ],
            ],
            [
                'slug' => 'pemeliharaan-layanan-perpustakaan-digital',
                'title' => 'Informasi Pemeliharaan Layanan Perpustakaan Digital',
                'type' => 'Pengumuman',
                'date' => '5 Desember 2026',
                'author' => 'UPT Perpustakaan',
                'excerpt' => 'Sejumlah layanan digital akan menjalani pemeliharaan berkala pada akhir pekan.',
                'image' => null,
                'body' => [
                    'Pemeliharaan berkala dilakukan untuk meningkatkan kinerja dan kenyamanan layanan perpustakaan digital.',
                    'Layanan luring di perpustakaan pusat tetap beroperasi seperti biasa selama masa pemeliharaan.',
                ],
            ],
            [
                'slug' => 'kolaborasi-kampus-dan-sekolah-mitra',
                'title' => 'Kampus Perluas Kolaborasi dengan Sekolah Mitra',
                'type' => 'Berita',
                'date' => '2 Desember 2026',
                'author' => 'Humas Universitas',
                'excerpt' => 'Kemitraan baru memperkuat praktik lapangan dan pengembangan pembelajaran berbasis kebutuhan sekolah.',
                'image' => null,
                'body' => ['Universitas memperluas kolaborasi dengan sekolah untuk menguatkan praktik lapangan, penelitian terapan, dan pengembangan bahan belajar.'],
            ],
            [
                'slug' => 'perubahan-layanan-akademik-libur-nasional',
                'title' => 'Penyesuaian Layanan Akademik Selama Libur Nasional',
                'type' => 'Pengumuman',
                'date' => '1 Desember 2026',
                'author' => 'Sekretariat Universitas',
                'excerpt' => 'Layanan administrasi kampus akan menyesuaikan jadwal operasional pada hari libur nasional.',
                'image' => null,
                'body' => ['Layanan tatap muka dan administrasi akademik menyesuaikan kalender libur nasional. Layanan daring tetap dapat diakses untuk kebutuhan informasi.'],
            ],
        ];
    }

    private function sampleMaterials(): array
    {
        $records = [
            ['rps-pedagogi-digital', 'Rencana Pembelajaran Semester: Pedagogi Digital', 'RPS', 'teknologi-pendidikan', 'Pedagogi Digital', 'Dr. Ratna Kusuma, M.Pd.', '2,4 MB', '1.240', '15 Desember 2026'],
            ['modul-desain-pembelajaran', 'Modul Desain Pembelajaran Berpusat pada Mahasiswa', 'Modul', 'teknologi-pendidikan', 'Desain Pembelajaran', 'Dr. Ratna Kusuma, M.Pd.', '3,1 MB', '986', '12 Desember 2026'],
            ['bahan-tayang-literasi-numerasi', 'Bahan Tayang Literasi dan Numerasi untuk Sekolah Dasar', 'Bahan Tayang', 'pendidikan-guru-sekolah-dasar', 'Pembelajaran Literasi SD', 'Maya Puspitasari, M.Pd.', '5,8 MB', '824', '10 Desember 2026'],
            ['lembar-kerja-pecahan', 'Lembar Kerja Eksplorasi Pecahan dan Pengukuran', 'Lembar Kerja', 'pendidikan-matematika', 'Pembelajaran Matematika SD', 'Dr. Bima Prasetyo, M.Si.', '1,6 MB', '702', '8 Desember 2026'],
            ['rps-evaluasi-pembelajaran', 'RPS Evaluasi Pembelajaran dan Asesmen Formatif', 'RPS', 'pendidikan-matematika', 'Evaluasi Pembelajaran', 'Dr. Bima Prasetyo, M.Si.', '2,1 MB', '654', '6 Desember 2026'],
            ['modul-pembelajaran-inklusif', 'Modul Praktik Pembelajaran Inklusif', 'Modul', 'pendidikan-luar-biasa', 'Pendidikan Inklusif', 'Nadia Rahma, M.Pd.', '3,7 MB', '613', '4 Desember 2026'],
            ['bahan-tayang-biologi-sel', 'Bahan Tayang Biologi Sel dan Organisasi Kehidupan', 'Bahan Tayang', 'pendidikan-biologi', 'Biologi Sel', 'Dr. Arif Wicaksono, M.Si.', '6,2 MB', '578', '2 Desember 2026'],
            ['lembar-kerja-menulis-kreatif', 'Lembar Kerja Menulis Kreatif Berbasis Cerita Rakyat', 'Lembar Kerja', 'pendidikan-bahasa-indonesia', 'Keterampilan Menulis', 'Siti Nurfadilah, M.Pd.', '1,8 MB', '531', '29 November 2026'],
            ['rps-media-pembelajaran', 'RPS Pengembangan Media Pembelajaran Interaktif', 'RPS', 'teknologi-pendidikan', 'Media Pembelajaran', 'Dimas Aditya, M.Pd.', '2,7 MB', '495', '26 November 2026'],
            ['modul-statistika-pendidikan', 'Modul Pengantar Statistika untuk Pendidikan', 'Modul', 'pendidikan-matematika', 'Statistika Pendidikan', 'Dr. Bima Prasetyo, M.Si.', '4,0 MB', '467', '24 November 2026'],
            ['bahan-tayang-sastra-anak', 'Bahan Tayang Sastra Anak dan Literasi Kritis', 'Bahan Tayang', 'pendidikan-bahasa-indonesia', 'Sastra Anak', 'Siti Nurfadilah, M.Pd.', '4,6 MB', '420', '21 November 2026'],
            ['lembar-kerja-observasi-tumbuhan', 'Lembar Kerja Observasi Keanekaragaman Tumbuhan', 'Lembar Kerja', 'pendidikan-biologi', 'Keanekaragaman Hayati', 'Dr. Arif Wicaksono, M.Si.', '2,0 MB', '386', '18 November 2026'],
        ];

        $programs = collect($this->samplePrograms())->keyBy('slug');

        return collect($records)->map(function (array $record) use ($programs): array {
            [$slug, $title, $category, $programSlug, $course, $author, $size, $downloads, $updatedAt] = $record;
            $program = $programs->get($programSlug);

            return [
                'slug' => $slug,
                'title' => $title,
                'category' => $category,
                'program_slug' => $programSlug,
                'program' => $program['degree'].' '.$program['name'],
                'program_name' => $program['name'],
                'course' => $course,
                'author' => $author,
                'size' => $size,
                'file_type' => 'PDF',
                'downloads' => number_format((int) $downloads + (int) session('public_material_downloads.'.$slug, 0), 0, ',', '.'),
                'updated_at' => $updatedAt,
                'description' => $title.' disusun sebagai bahan pendukung pembelajaran pada mata kuliah '.$course.' di Program Studi '.$program['name'].'. Dokumen ini memuat tujuan pembelajaran, ringkasan materi, aktivitas kelas, dan referensi yang dapat digunakan untuk memperkaya pengalaman belajar.',
                'faculty' => $program['faculty'],
            ];
        })->all();
    }

    private function testimonials(): array
    {
        return [
            [
                'quote' => 'Kampus ini memberi ruang bagi saya untuk bereksperimen dan belajar dari praktik pendidikan yang nyata.',
                'name' => 'Alya Putri',
                'role' => 'Mahasiswa Teknologi Pendidikan, 2024',
                'initials' => 'AP',
            ],
            [
                'quote' => 'Kolaborasi dosen dan sekolah mitra membuat ilmu yang kami pelajari terasa dekat dengan kebutuhan kelas.',
                'name' => 'Rizky Maulana',
                'role' => 'Alumni Pendidikan Matematika, 2022',
                'initials' => 'RM',
            ],
            [
                'quote' => 'Repositori perangkat ajar membantu saya menemukan inspirasi dan berbagi bahan belajar dengan rekan pendidik.',
                'name' => 'Dewi Anggraini',
                'role' => 'Guru Sekolah Mitra',
                'initials' => 'DA',
            ],
        ];
    }

    private function samplePdf(string $title): string
    {
        $safeTitle = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], Str::ascii($title));
        $stream = "BT\n/F1 18 Tf\n50 760 Td\n({$safeTitle}) Tj\n0 -32 Td\n/F1 11 Tf\n(Contoh unduhan untuk pratinjau portal Universitas Pendidikan.) Tj\n0 -20 Td\n(File demonstrasi - bukan dokumen akademik resmi.) Tj\nET";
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
