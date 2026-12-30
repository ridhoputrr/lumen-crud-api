# Lumen REST API CRUD (`lumen-crud-api`)

Aplikasi web CRUD data **Employee** berbasis **Laravel Lumen 10** yang mengonsumsi REST API eksternal (`dummy.restapiexample.com`) dengan mekanisme *fallback* otomatis ke `jsonplaceholder.typicode.com` serta cache lokal (`storage/app/employees_fallback.json`) agar fitur Create, Read, Update, dan Delete tetap dapat diuji saat API utama terkena *rate limit* (429) atau sedang tidak dapat diakses.

## Identitas
- **Nama:** Ridho Putra Nasrulah
- **NIM:** D112411020
- **Kelas:** IF-5A
- **Program Studi:** Teknik Informatika – Politeknik TEDC Bandung
- **Mata Kuliah:** Interoperabilitas

## Fitur Utama
1. **Autentikasi Login** — Halaman login (`/login`) dengan proteksi middleware `auth.simple` menggunakan signed cookie (`HttpOnly`).
2. **List Data** — Tabel daftar employee (`/employees`) yang terurut berdasarkan ID, lengkap dengan indikator sumber data.
3. **Tambah Data** — Tombol **Tambah Data** (`/employees/create`) dengan form input dan tombol submit.
4. **Detail Data** — Halaman detail (`/employees/{id}`) saat mengklik tombol **View**.
5. **Edit Data** — Form edit (`/employees/{id}/edit`) yang menampilkan data sebelumnya beserta tombol **Save Edit**.
6. **Hapus Data** — Aksi **Delete** dengan alert konfirmasi (`confirm`) sebelum data dihapus.
7. **Tampilan Minimalis Modern** — Menggunakan Bootstrap 5.3.3 dan tipografi yang bersih.

## Tech Stack
- PHP 8.2+
- Laravel Lumen 10
- GuzzleHTTP (`guzzlehttp/guzzle`)
- Bootstrap 5.3.3 (CDN)

## Cara Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone https://github.com/ridhoputrr/lumen-crud-api.git
   cd lumen-crud-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Salin file environment**
   ```bash
   cp .env.example .env
   ```
   Pastikan konfigurasi berikut ada di dalam `.env`:
   ```env
   EXTERNAL_API_BASE=https://dummy.restapiexample.com/api/v1
   EXTERNAL_API_FALLBACK=https://jsonplaceholder.typicode.com
   APP_AUTH_USER=admin
   APP_AUTH_PASS=123456
   APP_AUTH_KEY=lumen-crud-secret-key
   ```

4. **Jalankan server lokal**
   ```bash
   php -S localhost:8000 -t public
   ```

5. **Akses di browser**
   Buka `http://localhost:8000/login`

## Akun Demo
- **Username:** `admin`
- **Password:** `123456`

## Daftar Endpoint / Route
| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/login` | Menampilkan form login |
| `POST` | `/login` | Memproses autentikasi login |
| `POST` | `/logout` | Menghapus sesi cookie & logout |
| `GET` | `/employees` | Menampilkan list data employee |
| `GET` | `/employees/create` | Menampilkan form tambah data |
| `POST` | `/employees` | Menyimpan data employee baru |
| `GET` | `/employees/{id}` | Menampilkan detail employee |
| `GET` | `/employees/{id}/edit` | Menampilkan form edit employee |
| `PUT` | `/employees/{id}` | Menyimpan perubahan data employee |
| `DELETE` | `/employees/{id}` | Menghapus data employee |
