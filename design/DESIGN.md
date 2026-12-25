# Sistem Desain — Portal Universitas Pendidikan

Dokumen ini merangkum token dan pola visual yang digunakan pada delapan halaman Stitch di folder ini. Desain ditujukan untuk portal akademik resmi dengan nuansa formal, modern, dan mudah dibaca.

## Warna

| Peran | Warna |
| --- | --- |
| Biru utama | `#0F2A56` |
| Biru hover | `#162F5B` |
| Aksen emas | `#EAB308` |
| Latar halaman | `#F8FAFC` |
| Permukaan kartu | `#FFFFFF` |
| Permukaan lembut | `#F1F5F9` |
| Permukaan muted | `#E2E8F0` |
| Teks utama | `#0F172A` |
| Teks sekunder | `#475569` |
| Outline | `#64748B` |
| Border | `#CBD5E1` |
| Status sukses | `#15803D` (latar `#DCFCE7`) |
| Status peringatan | `#B45309` (latar `#FEF3C7`) |
| Status error | `#BA1A1A` (latar `#FFDAD6`) |

Gunakan biru untuk navigasi dan aksi utama; gunakan emas untuk aksen, penanda aktif, atau aksi yang perlu menonjol.

## Tipografi

- **Yrsa**, bobot 700: judul display dan identitas dengan karakter editorial.
- **Commissioner**, bobot 400/600/700: judul, isi, label, navigasi, dan tombol.
- **Source Code Pro**, bobot 500: teks monospace bila diperlukan.
- **Material Symbols Outlined**: ikon antarmuka.

Skala ukuran desktop, dengan ukuran layar kecil untuk display dan headline besar:

| Gaya | Ukuran / tinggi baris |
| --- | --- |
| Display besar | 48 / 54 px; mobile 32 / 38 px |
| Headline besar | 36 / 42 px; mobile 28 / 34 px |
| Headline sedang | 24 / 32 px |
| Headline kecil | 20 / 28 px |
| Judul sedang | 16 / 24 px |
| Isi besar | 16 / 26 px |
| Isi sedang | 14 / 22 px |
| Label besar | 14 / 20 px |
| Label kecil | 12 / 16 px |
| Monospace kecil | 12 / 16 px |

## Jarak dan bentuk

- Skala jarak utama: **4, 8, 16, 24, 32, dan 64 px**.
- Margin halaman desktop: **32 px**; jarak antarseksi: **64 px**.
- Radius sudut: **6, 8, 12, 16, dan 24 px**; gunakan radius penuh untuk chip atau avatar.
- Border tipis `#CBD5E1` dan permukaan putih membedakan kartu dari latar `#F8FAFC`.

## Komponen dan pola

- **Navigasi publik**: bar biru tua, identitas institusi, tautan halaman, dan tombol login; tautan aktif diberi aksen emas.
- **Hero beranda**: judul besar, deskripsi singkat, CTA utama berwarna emas, CTA sekunder berbingkai, kontrol slider, dan citra kampus.
- **Judul bagian**: label konteks kecil, headline yang jelas, dan tautan “lihat semua” bila tersedia.
- **Kartu konten**: kartu berita, pengumuman, program studi, fasilitas, testimoni, dan perangkat ajar dengan hierarki judul–deskripsi yang konsisten.
- **Repositori**: pencarian serta filter kategori/program studi dikelompokkan di atas daftar; badge menandai kategori dan tipe file; metadata ukuran dan jumlah unduhan mendukung pemindaian cepat.
- **Detail konten**: judul dan metadata di bagian atas, isi dalam kolom yang mudah dibaca, serta CTA unduh yang menonjol pada detail perangkat ajar.
- **Kontrol formulir**: label di atas input, border netral, fokus biru, dan jarak antarfield yang rapat namun jelas.
- **Tombol**: aksi utama biru dengan teks putih; aksen emas digunakan untuk aksi kontekstual atau CTA hero. Perubahan state memakai transisi singkat 150 ms.
- **Dashboard admin**: sidebar navigasi, header halaman, kartu statistik, tabel berborder, status terbit berbentuk badge, dan aksi edit/hapus.
- **Form admin**: field metadata, pilihan kategori/program studi/status, area unggah dokumen dan sampul, serta tombol simpan dan batal.
- **Footer publik**: identitas dan kontak institusi, tautan sistem informasi, serta akses cepat.

## Berkas halaman

HTML dan tangkapan layar PNG menggunakan nama yang sama untuk tiap halaman. Tangkapan layar dibuat dari HTML pada viewport desktop 1280 px.
