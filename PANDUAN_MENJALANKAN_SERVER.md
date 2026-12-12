# Cara Menjalankan Server KREOVA

Buka 2 terminal terpisah dari folder root proyek `kreova`:

### 1. Jalankan Backend (Laravel API)
```powershell
cd kreova-backend
php artisan serve --host=127.0.0.1 --port=8000
```
Aktif di: `http://127.0.0.1:8000`

### 2. Jalankan Frontend (Vue + Vite)
```powershell
cd kreova-frontend
npm run dev
```
Aktif di:
- Halaman Depan: `http://localhost:5173/`
- Admin CMS: `http://localhost:5173/admin`
