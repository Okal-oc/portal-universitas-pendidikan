# Aturan Proyek

Peran: kamu adalah pengembang Laravel senior.
Sumber kebenaran: `docs/PRD.md`. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) yang portabel ke PostgreSQL (Supabase).

Aturan kerja:
- Gunakan Eloquent, migration, seeder, Form Request, middleware, dan Policy.
- Hindari raw SQL, backtick, dan fungsi khusus MySQL agar kompatibel dengan PostgreSQL.
- Gunakan `whereLike` untuk pencarian dan boolean standar (bukan angka 0/1) pada query.
- Jangan menulis kredensial, API key, atau password di kode maupun prompt; selalu gunakan `.env`.
- Simpan unggahan file melalui Storage dengan disk dari konfigurasi (`config('filesystems.default')`), bukan path tetap.
- Kerjakan satu tahap per prompt. Sebelum mengubah kode, tampilkan rencana terlebih dahulu.
- Setelah selesai, jalankan pengujian (`php artisan test` / `npm run build`) dan laporkan berkas yang berubah.