Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: bangun FRONTEND halaman publik portal Universitas Pendidikan saja.
- Layout Blade dengan komponen navbar, footer, card berita, card perangkat ajar, dan judul bagian.
- Halaman publik yang wajib dibuat:
  1. Beranda (hero slider, sambutan rektor, berita dan pengumuman, ringkasan program studi, fasilitas, pratinjau Repositori Perangkat Ajar terbaru, testimoni, footer)
  2. Profil (visi, misi, dan tujuan)
  3. Program Studi
  4. Fasilitas
  5. Daftar dan detail Berita & Pengumuman
  6. Repositori Perangkat Ajar (kolom pencarian, filter kategori RPS/Modul/Bahan Tayang/Lembar Kerja dan program studi, daftar kartu dengan tipe file, ukuran file, jumlah unduhan, tombol Detail dan Unduh, serta paginasi)
  7. Detail Perangkat Ajar (informasi lengkap, ukuran/tipe file, jumlah unduhan, tombol Unduh, dan daftar perangkat ajar terkait)
- Tailwind CSS dan Alpine.js (hero slider, menu mobile) dipasang melalui Vite, bukan CDN.
- Ikuti warna, tipografi, jarak, dan komponen di design/DESIGN.md.
- Gunakan data contoh (dummy) di controller; belum ada migration atau database.
- Pastikan tampilan rapi dan responsif pada lebar 360 px (mobile) dan 1366 px (desktop).

Tampilkan rencana terlebih dahulu. Setelah saya setujui, kerjakan, jalankan npm run build, dan periksa semua route.