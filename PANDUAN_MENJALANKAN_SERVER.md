# Panduan Menjalankan Server KREOVA (Frontend & Backend)

Panduan ini ditujukan untuk tim kolaborasi agar dapat menjalankan proyek **KREOVA** (`kreova-frontend` + `kreova-backend`) secara lokal setelah melakukan `git clone`.

---

## 1. Prasyarat Sistem

Pastikan perangkat Anda sudah terpasang:
- **Node.js** `>= 20.x` & **npm**
- **PHP** `>= 8.2` (dengan ekstensi `pdo_sqlite` atau `pdo_mysql`)
- **Composer** `>= 2.x`
- **Git**

---

## 2. Clone Repository

```bash
git clone https://github.com/ismailrosid/kreova-web.git
cd kreova-web
```

---

## 3. Setup & Jalankan Backend (`kreova-backend`)

Buka **Terminal 1**, lalu jalankan perintah berikut secara berurutan:

```bash
cd kreova-backend

# 1. Install dependency PHP / Laravel
composer install

# 2. Salin file environment (jika belum ada .env)
copy .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Buat file database SQLite (jika menggunakan SQLite lokal)
type nul > database\database.sqlite

# 5. Jalankan migrasi tabel & seeder konten (ID & EN)
php artisan migrate
php artisan db:seed --class=KreovaContentSeeder

# 6. Jalankan server Laravel API
php artisan serve --host=127.0.0.1 --port=8000
```

> **Catatan Database MySQL (Opsional):**  
> Jika ingin menggunakan MySQL (misal XAMPP), ubah konfigurasi `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `kreova-backend/.env`, lalu jalankan `php artisan migrate` dan `php artisan db:seed --class=KreovaContentSeeder`.

Backend API akan aktif di:
- Base URL: `http://127.0.0.1:8000`
- Contoh endpoint: `http://127.0.0.1:8000/api/v1/home?lang=id`

---

## 4. Setup & Jalankan Frontend (`kreova-frontend`)

Buka **Terminal 2** (biarkan Terminal 1 tetap berjalan), lalu jalankan:

```bash
cd kreova-frontend

# 1. Install dependency Node.js
npm install

# 2. Salin file environment
copy .env.example .env

# 3. Jalankan Vite dev server
npm run dev
```

Isi bawaan `kreova-frontend/.env`:
```env
VITE_CONTENT_SOURCE=api
VITE_API_BASE_URL=http://127.0.0.1:8000/api/v1
```
*(Ubah `VITE_CONTENT_SOURCE=json` jika ingin menjalankan frontend secara mandiri tanpa backend Laravel.)*

Frontend akan aktif di:
- **Halaman Depan**: `http://localhost:5173/` (atau `http://127.0.0.1:5173/`)
- **Halaman Admin CMS**: `http://localhost:5173/admin`

---

## 5. Build Production (Frontend)

Untuk membuild aset siap produksi:

```bash
cd kreova-frontend
npm run build
```

Hasil build tersimpan di `kreova-frontend/dist/`.
