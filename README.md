# Tugas 6 Laravel - Authentication, JWT, & Middleware

Proyek ini adalah implementasi REST API untuk manajemen **Author** dan **Genre** menggunakan Laravel 11 dengan sistem autentikasi **JWT (JSON Web Token)** dan **Role-Based Access Control (RBAC)** via Middleware.

## 🛠️ Fitur & Hak Akses
Sesuai dengan instruksi tugas:
- **Public Access**: Semua orang (guest) dapat mengakses fitur `Read All` dan `Show` pada Author dan Genre.
- **Admin Access**: Hanya pengguna dengan role `admin` yang dapat melakukan `Create`, `Update`, dan `Destroy`.
- **Authentication**: Menggunakan JWT Stateless Authentication.

## 🚀 Teknologi yang Digunakan
- **Framework**: Laravel 13
- **Auth**: [Tymon/jwt-auth](https://github.com/tymon/jwt-auth)
- **Database**: MySQL/MariaDB
- **Tools**: Postman / Posting (API Testing)

---

## 📸 Screenshots Testing (Postman)

### 1. Registrasi Akun Admin
Tunjukkan proses pendaftaran user baru dengan role `admin`.
![Register Admin](./img/register-admin.png)

### 2. Login & Mendapatkan Token JWT
Proses autentikasi untuk mendapatkan `access_token` yang akan digunakan di header.
![Login JWT](./img/login.png)

### 3. Read Data (Public Access)
Membuktikan bahwa data dapat diakses tanpa login (Status 200 OK).
![Read Public](./img/get-genres-public.png)

### 4. Create Data (Admin Authorized)
Proses menambah data menggunakan `Bearer Token` di Authorization header.
![Create Admin](./img/create-genres-admin.png)

### 5. Penolakan Akses (Unauthorized)
Membuktikan bahwa User biasa atau Guest tidak bisa menghapus/menambah data (Status 403/401).
![Unauthorized Access](./img/create-genres-noauth2.png)

---

## ⚙️ Cara Instalasi
1. Clone repository:
   ```bash
   git clone https://https://github.com/Minkqwqw/Tugas-6-Laravel.git
   ```
   

2. Install dependencies:
```Bash
composer install
```


3. Generate App Key & JWT Secret:
```Bash
php artisan key:generate
php artisan jwt:secret
Run Migration:
```

```Bash
php artisan migrate
```

Serve:
```Bash
php artisan serve
```