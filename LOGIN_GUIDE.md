# Login Admin Guide

Panduan lengkap sistem login admin untuk Website Katalog Laptop.

---

## Kredensial Login

**Username:** `admin`  
**Password:** `admin123`

---

## Cara Login

### 1. Akses Halaman Login
- Klik tombol **"Login"** di navbar website
- Atau akses langsung: `http://localhost:8080/login`

### 2. Masukkan Kredensial
- Username: `admin`
- Password: `admin123`

### 3. Klik Tombol Login
- Jika berhasil, akan redirect ke Admin Panel
- Jika gagal, akan muncul pesan error

---

## Fitur Login

### Halaman Login (`/login`)
- Form login dengan username dan password
- Info box dengan demo credentials
- Validasi input (required fields)
- CSRF protection
- Error message jika login gagal
- Link kembali ke website

### Session Management
- Session disimpan setelah login berhasil
- Session key: `admin_logged_in` dan `admin_username`
- Session otomatis cek di setiap halaman admin
- Session dihapus saat logout

### Proteksi Admin Panel
- Semua halaman admin dilindungi filter `adminauth`
- Jika belum login, redirect ke `/login`
- Pesan error: "Silakan login terlebih dahulu!"

---

## Flow Login

```
1. User klik "Login" di navbar
   ↓
2. Tampil halaman login (/login)
   ↓
3. User input username & password
   ↓
4. Submit form ke /auth/authenticate
   ↓
5. Validasi kredensial:
   - Jika benar: Set session → Redirect ke /admin
   - Jika salah: Redirect ke /login dengan error
```

---

## Flow Logout

```
1. User klik "Logout" di navbar/admin panel
   ↓
2. Request ke /logout
   ↓
3. Destroy session
   ↓
4. Redirect ke homepage dengan pesan sukses
```

---

## Navbar Dinamis

### Sebelum Login
```
[Home] [Login]
```

### Setelah Login
```
[Home] [Admin] [Logout]
```

---

## Admin Panel Setelah Login

### Navbar Admin
```
Admin Panel - Katalog Laptop    [Kembali ke Website] [Logout]
```

### Welcome Message
```
Kelola Data Laptop
Selamat datang, admin!
```

---

## URL & Routes

| Halaman | URL | Method | Filter |
|---------|-----|--------|--------|
| Login Page | /login | GET | - |
| Authenticate | /auth/authenticate | POST | - |
| Logout | /logout | GET | - |
| Admin Panel | /admin | GET | adminauth |
| Admin Create | /admin/create | GET | adminauth |
| Admin Store | /admin/store | POST | adminauth |
| Admin Edit | /admin/edit/{id} | GET | adminauth |
| Admin Update | /admin/update/{id} | POST | adminauth |
| Admin Delete | /admin/delete/{id} | GET | adminauth |

---

## Security Features

### 1. Session-Based Authentication
- Menggunakan CodeIgniter session
- Session disimpan di server
- Secure dan reliable

### 2. CSRF Protection
- Semua form dilindungi CSRF token
- Auto-generated oleh CodeIgniter

### 3. Filter Protection
- Custom filter `AdminAuth`
- Cek session sebelum akses admin
- Auto redirect jika belum login

### 4. Password (Hardcoded)
- Username dan password hardcoded di controller
- Untuk production, gunakan database dengan password hash
- Saat ini: Simple authentication untuk demo

---

## Testing Login

### Test Case 1: Login Berhasil
```
1. Akses: http://localhost:8080/login
2. Input: username = admin, password = admin123
3. Klik Login
4. Expected: Redirect ke /admin dengan pesan sukses
```

### Test Case 2: Login Gagal (Password Salah)
```
1. Akses: http://localhost:8080/login
2. Input: username = admin, password = salah
3. Klik Login
4. Expected: Kembali ke /login dengan error message
```

### Test Case 3: Akses Admin Tanpa Login
```
1. Logout atau clear session
2. Akses: http://localhost:8080/admin
3. Expected: Redirect ke /login dengan error message
```

### Test Case 4: Logout
```
1. Login terlebih dahulu
2. Klik tombol Logout
3. Expected: Redirect ke homepage, session destroyed
```

---

## Troubleshooting

### Error: Session tidak tersimpan
```bash
# Cek folder writable/session/ ada dan writable
# Atau cek konfigurasi session di .env
```

### Error: Redirect loop
```bash
# Clear browser cache dan cookies
# Restart server: php spark serve
```

### Error: CSRF token mismatch
```bash
# Pastikan form ada <?= csrf_field() ?>
# Clear browser cache
```

---

## Upgrade ke Database Authentication

Untuk production, upgrade ke database authentication:

### 1. Buat tabel users
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) 
VALUES ('admin', '$2y$10$...');  -- password hash
```

### 2. Update Auth Controller
```php
// Ganti hardcoded dengan query database
$user = $userModel->where('username', $username)->first();

if ($user && password_verify($password, $user['password'])) {
    // Login success
}
```

### 3. Tambah Fitur
- Register user baru
- Forgot password
- Change password
- Multiple admin roles
- Activity log

---

## Best Practices

1. **Jangan hardcode password** di production
2. **Gunakan password hash** (bcrypt/argon2)
3. **Implement rate limiting** untuk prevent brute force
4. **Add remember me** feature
5. **Log login attempts** untuk security audit
6. **Use HTTPS** di production
7. **Set session timeout** yang reasonable
8. **Implement 2FA** untuk extra security

---

## Demo Credentials (Reminder)

```
Username: admin
Password: admin123
```

**PENTING:** Ganti credentials ini di production!

---

**Login system siap digunakan!**

Akses: `http://localhost:8080/login`
