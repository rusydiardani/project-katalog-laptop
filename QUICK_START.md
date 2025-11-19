# 🚀 Quick Start Guide

Panduan cepat untuk menjalankan Website Katalog Laptop

## ⚡ 3 Langkah Mudah

### 1️⃣ Setup Database (2 menit)
```sql
-- Buka phpMyAdmin atau MySQL client
-- Buat database baru
CREATE DATABASE katalog_laptop;

-- Import file SQL
-- Gunakan menu Import di phpMyAdmin
-- Pilih file: katalog_laptop.sql
```

### 2️⃣ Konfigurasi (1 menit)
Edit file `.env`:
```env
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = katalog_laptop
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 3️⃣ Jalankan (30 detik)
```bash
php spark serve
```

**Selesai!** Buka browser: `http://localhost:8080`

---

## 📱 Fitur yang Bisa Dicoba

### Website
✅ Lihat semua laptop di halaman home  
✅ Cari laptop dengan keyword "asus"  
✅ Filter berdasarkan kategori "gaming"  
✅ Klik laptop untuk lihat detail  
✅ Lihat laptop sejenis di halaman detail  

### Admin Panel
✅ Login di `/login` (username: admin, password: admin123)  
✅ Akses admin panel di `/admin`  
✅ Tambah laptop baru  
✅ Edit data laptop  
✅ Hapus laptop  
✅ Logout setelah selesai  

### API Testing
Buka file `test_api.html` di browser untuk test API dengan UI interaktif

Atau gunakan cURL:
```bash
# Get all laptops
curl http://localhost:8080/api/laptops

# Search
curl "http://localhost:8080/api/laptops?search=asus"

# Get by ID
curl http://localhost:8080/api/laptops/2
```

---

## 🎯 URL Penting

| Halaman | URL |
|---------|-----|
| Website Home | http://localhost:8080 |
| Detail Laptop | http://localhost:8080/laptop/2 |
| Login Admin | http://localhost:8080/login |
| Admin Panel | http://localhost:8080/admin |
| API Laptops | http://localhost:8080/api/laptops |
| API Test UI | Buka file `test_api.html` |

**Login Credentials:**
- Username: `admin`
- Password: `admin123`

---

## 🐛 Troubleshooting Cepat

### Error: Database connection failed
```bash
# Cek MySQL sudah running
# Cek username & password di .env
# Pastikan database katalog_laptop sudah dibuat
```

### Error: 404 Not Found
```bash
# Pastikan menjalankan: php spark serve
# Jangan gunakan XAMPP htdocs langsung
# Atau setup virtual host dengan benar
```

### Gambar tidak muncul
```
# Normal! Gambar menggunakan placeholder
# Untuk gambar real, simpan di: public/images/
```

---

## 📚 Dokumentasi Lengkap

- **README_PROJECT.md** - Informasi lengkap project
- **API_DOCUMENTATION.md** - Dokumentasi API detail
- **ADMIN_GUIDE.md** - Panduan admin panel
- **CARA_MENJALANKAN.md** - Panduan instalasi lengkap

---

## ✨ Sample Data

Database sudah include sample data:
- 9 laptop dari berbagai brand (Asus, Dell, Lenovo, Acer)
- 3 kategori (gaming, working, slim)
- Harga mulai dari 15 juta - 22 juta

---

**Happy Coding! 🎉**
