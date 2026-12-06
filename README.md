# Server HQ - Sirri Control Tower

Aplikasi perpustakaan digital berbasis PHP (dashboard, perpustakaan PDF, materi, tugas) dengan sistem login.

## Struktur

- `index.php` — halaman landing
- `mlebu.php` — login normal
- `lvl2login.php` — login mini-game (hard mode)
- `proses_login.php` — proses login (username/password diganti di file ini)
- `dashboard.php`, `perpustakaan.php`, `materi.php`, `tugas.php` — halaman utama
- `books/`, `materi/`, `tugas/` — folder isi file (tidak disertakan di repo)

## Deploy ke Railway

1. Push folder ini ke repo GitHub
2. Buka [railway.app](https://railway.app) → New Project → Deploy from GitHub repo
3. Railway otomatis membaca `nixpacks.toml` (PHP 8.2 + session)
4. Upload PDF/file buku langsung ke folder `books/`, `materi/`, `tugas/` di server Railway (via konsol / volume mount)

## Catatan

- Akun login diganti di `proses_login.php`
- File PDF tidak disertakan karena ukurannya besar; tampilkan lokal bisa dengan meletakkan file ke folder masing-masing
