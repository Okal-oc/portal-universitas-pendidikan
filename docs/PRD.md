# PRD Portal Institusi: Universitas Pendidikan

## 1. Latar Belakang dan Tujuan
Portal profil resmi Universitas Pendidikan sebagai pusat informasi akademik bagi publik, sekaligus menyediakan **repositori perangkat ajar** yang dapat dicari dan diunduh secara mudah. Seluruh konten dikelola oleh admin dan editor melalui dashboard.

## 2. Pengguna
- **Pengunjung (Publik):** calon mahasiswa, mahasiswa, dosen, guru, orang tua, mitra.
- **Editor:** mengelola berita, pengumuman, dan perangkat ajar.
- **Admin:** mengelola seluruh konten, data institusi, perangkat ajar, dan pengguna.

## 3. Fitur Publik
- **Beranda:** hero slider, sambutan rektor, berita terbaru, pengumuman, ringkasan program studi, fasilitas, testimoni, dan pratinjau repositori perangkat ajar.
- **Profil:** visi, misi, dan tujuan institusi.
- **Program Studi:** daftar dan detail program studi.
- **Fasilitas:** daftar fasilitas kampus.
- **Berita & Pengumuman:** daftar dengan paginasi, pencarian, dan halaman detail berbasis slug unik.
- **Modul Khusus — Repositori Perangkat Ajar:** daftar perangkat ajar (RPS, modul, bahan tayang, lembar kerja) dengan pencarian, filter kategori dan program studi, paginasi, halaman detail berbasis slug unik, tombol **Unduh**, serta pencatatan jumlah unduhan.
- **Footer:** informasi kontak dan tautan sistem informasi.

## 4. Fitur Admin
- Login & logout (tanpa registrasi publik) dengan pembatasan percobaan login.
- Dashboard ringkasan jumlah konten dan total unduhan perangkat ajar.
- CRUD hero slider, sambutan, visi-misi (`pages`), berita & pengumuman (`posts`), program studi (`study_programs`), fasilitas (`facilities`), testimoni (`testimonials`), tautan (`site_links`), dan pengguna (`users`).
- **CRUD Modul Khusus (`teaching_materials`):** unggah berkas perangkat ajar (PDF/DOCX/PPTX) dan sampul opsional, isi judul, kategori, program studi terkait, nama penyusun, deskripsi, status terbit, serta kelola file yang dapat diunduh.

## 5. Hak Akses
- **Admin:** akses penuh ke semua modul termasuk manajemen pengguna (`users`).
- **Editor:** hanya dapat mengelola berita & pengumuman (`posts`) serta perangkat ajar (`teaching_materials`). Ditolak (HTTP 403) saat mengakses manajemen pengguna dan modul lainnya.

## 6. Data Utama
Tabel utama selain `users`:
- `posts` (berita & pengumuman, dengan `slug` unik)
- `pages` (sambutan, visi-misi)
- `study_programs` (program studi)
- `facilities` (fasilitas)
- `hero_slides` (slider beranda)
- `testimonials` (testimoni)
- `site_links` (tautan footer)
- `teaching_materials` (**modul khusus**): `id`, `title`, `slug` (unik), `category`, `study_program_id` (nullable FK), `author_name`, `description`, `file_path`, `file_size`, `file_type`, `cover_path` (nullable), `download_count` (default 0), `is_published` (boolean), `timestamps`.

## 7. Kebutuhan Non-Fungsional
- Responsif dan rapi pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Validasi di sisi server (Form Request), proteksi CSRF, hash password.
- Paginasi dan slug unik pada konten publik (`posts` dan `teaching_materials`).
- Validasi tipe dan ukuran berkas unggahan (gambar maks. 2 MB; perangkat ajar maks. 10 MB format PDF/DOCX/PPTX).

## 8. Teknologi
- Laravel 13, Blade, Tailwind CSS, Alpine.js (via Vite, bukan CDN).
- Database: MySQL (lokal), lalu PostgreSQL di Supabase (online).
- Penyimpanan berkas: disk lokal `public` saat pengembangan, lalu Supabase Storage (S3) saat deploy.
- Kode portabel ke PostgreSQL: gunakan Eloquent, hindari raw SQL dan fungsi khusus MySQL.

## 9. Di Luar Lingkup
PMB online, SIAKAD, sistem pembayaran, dan komentar publik.

## 10. Kriteria Selesai
- Konten yang disimpan admin tampil di halaman publik.
- Pengunjung dapat mencari, memfilter, melihat detail, dan mengunduh berkas di **Repositori Perangkat Ajar**, lalu `download_count` bertambah.
- Editor dapat mengelola `posts` dan `teaching_materials`, namun **ditolak (403)** saat membuka manajemen pengguna.
- Minimal 5 feature test lulus (`php artisan test`), termasuk uji 403 editor.
- Tampilan rapi pada lebar 360 px dan 1366 px.
- Aplikasi berjalan online di Vercel dengan PostgreSQL & Storage Supabase.