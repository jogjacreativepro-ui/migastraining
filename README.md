# MIGAS Training (Laravel 12 + Livewire + Filament + Tailwind CSS)

Platform informasi pelatihan minyak, gas, keandalan aset, portal peserta, dan panel admin MIGAS Training.

## Tech Stack
- **Backend**: Laravel 12 (PHP 8.2/8.3), MySQL 8.4 / SQLite
- **Frontend**: Blade, Livewire, Alpine.js, Tailwind CSS v4 (Vite), Lucide Icons
- **Admin Panel**: Filament (`/admin`)
- **QR & Verifikasi**: `bacon/bacon-qr-code` (SVG lokal)
- **Testing**: Pest PHP (`php artisan test`)

## Menjalankan Secara Lokal
1. Instal dependensi PHP & Node:
   ```sh
   composer install
   npm install
   npm run build
   ```
2. Salin `.env.example` ke `.env`, atur koneksi database, lalu jalankan migrasi & seeder:
   ```sh
   php artisan key:generate
   php artisan migrate --seed
   ```
3. Jalankan server pengembangan:
   ```sh
   php artisan serve
   ```
4. Untuk membuat akun admin Filament, daftarkan akun terlebih dahulu lewat `/register`, lalu jalankan:
   ```sh
   php artisan migas:promote-admin email@anda.com
   ```

## Pengujian
```sh
php artisan test
```

## Deployment (Docker + Caddy)
1. Salin `deploy/.env.example` menjadi `deploy/.env` lalu isi `APP_KEY` dan password database.
2. Jalankan:
   ```sh
   docker compose --env-file deploy/.env -f deploy/compose.yaml up -d --build
   ```
3. Endpoint `/health` mengembalikan `ok` bila koneksi database dan migrasi siap.
