# 🔧 Troubleshooting Guide

Panduan mengatasi masalah umum pada Website Katalog Laptop

---

## 🗄️ Database Issues

### ❌ Error: Database connection failed
**Penyebab:**
- MySQL belum running
- Username/password salah
- Database belum dibuat

**Solusi:**
```bash
# 1. Pastikan MySQL running (XAMPP/WAMP)
# 2. Cek konfigurasi di .env:

database.default.hostname = localhost
database.default.database = katalog_laptop
database.default.username = root
database.default.password = 

# 3. Buat database jika belum ada:
CREATE DATABASE katalog_laptop;

# 4. Import file katalog_laptop.sql
```

### ❌ Error: Table 'laptops' doesn't exist
**Solusi:**
```bash
# Import ulang file katalog_laptop.sql
# Pastikan database katalog_laptop sudah dipilih saat import
```

---

## 🌐 Server Issues

### ❌ Error: 404 Not Found
**Penyebab:**
- Server belum dijalankan
- Mengakses URL yang salah
- .htaccess tidak berfungsi

**Solusi:**
```bash
# Gunakan PHP built-in server:
php spark serve

# Akses: http://localhost:8080
# BUKAN: http://localhost/Apiweb
```

### ❌ Error: Port 8080 already in use
**Solusi:**
```bash
# Gunakan port lain:
php spark serve --port=8081

# Akses: http://localhost:8081
```

### ❌ Error: php command not found
**Solusi:**
```bash
# Windows: Tambahkan PHP ke PATH
# Atau gunakan full path:
C:\xampp\php\php.exe spark serve
```

---

## 🎨 Frontend Issues

### ❌ Gambar tidak muncul
**Ini Normal!**
- Gambar menggunakan placeholder dari via.placeholder.com
- Untuk gambar real, simpan di folder `public/images/`
- Update path di database: `/images/nama_file.jpg`

**Contoh:**
```sql
UPDATE laptops 
SET gambar = '/images/asus_rog.jpg' 
WHERE id = 1;
```

### ❌ CSS tidak load
**Solusi:**
```bash
# Pastikan file ada di: public/css/style.css
# Cek browser console untuk error
# Clear browser cache (Ctrl + F5)
```

---

## 🔌 API Issues

### ❌ API returns 404
**Cek:**
1. URL benar: `http://localhost:8080/api/laptops`
2. Server sudah running: `php spark serve`
3. Routes sudah benar: `php spark routes`

### ❌ API returns empty data
**Solusi:**
```sql
-- Cek data di database:
SELECT * FROM laptops;

-- Jika kosong, import ulang katalog_laptop.sql
```

### ❌ CORS Error saat test API
**Solusi:**
```php
// Tambahkan di app/Config/Filters.php
// Atau gunakan test_api.html yang sudah disediakan
```

---

## 📝 Code Issues

### ❌ Error: Class not found
**Solusi:**
```bash
# Regenerate autoload:
composer dump-autoload

# Atau install ulang:
composer install
```

### ❌ Error: Undefined method
**Solusi:**
```bash
# Pastikan menggunakan PHP 8.1+
php -v

# Update CodeIgniter jika perlu:
composer update
```

---

## 🧪 Testing Issues

### ❌ test_api.html tidak bisa connect
**Cek:**
1. Server running: `php spark serve`
2. URL di test_api.html benar: `http://localhost:8080/api`
3. Browser console untuk error detail

### ❌ cURL command tidak work
**Windows:**
```bash
# Gunakan PowerShell atau Git Bash
# Atau gunakan Postman/Insomnia
```

---

## 🔍 Debug Mode

### Enable Debug Mode
Edit `.env`:
```env
CI_ENVIRONMENT = development
```

### Lihat Error Detail
```php
// Error akan muncul di browser
// Atau cek di: writable/logs/log-YYYY-MM-DD.log
```

---

## 📊 Performance Issues

### Website lambat
**Solusi:**
```bash
# 1. Disable toolbar di production
CI_ENVIRONMENT = production

# 2. Enable caching
# 3. Optimize database queries
# 4. Compress images
```

---

## 🆘 Masih Bermasalah?

### Langkah Debugging:
1. ✅ Cek error di browser console (F12)
2. ✅ Cek error di terminal/command prompt
3. ✅ Cek log file: `writable/logs/`
4. ✅ Test dengan data minimal
5. ✅ Restart server dan database

### Reset Project:
```bash
# 1. Drop database
DROP DATABASE katalog_laptop;

# 2. Buat ulang
CREATE DATABASE katalog_laptop;

# 3. Import ulang
# Import katalog_laptop.sql

# 4. Restart server
php spark serve
```

---

## 📞 Checklist Sebelum Bertanya

- [ ] MySQL sudah running?
- [ ] Database katalog_laptop sudah dibuat?
- [ ] File katalog_laptop.sql sudah diimport?
- [ ] File .env sudah dikonfigurasi?
- [ ] Server sudah running (php spark serve)?
- [ ] Mengakses URL yang benar (localhost:8080)?
- [ ] Browser console tidak ada error?
- [ ] PHP version 8.1+?

---

## 💡 Tips

1. **Selalu gunakan `php spark serve`** untuk development
2. **Jangan edit file di folder `system/`**
3. **Backup database sebelum testing**
4. **Clear browser cache jika CSS tidak update**
5. **Gunakan browser modern (Chrome, Firefox, Edge)**

---

## 🎯 Quick Fix Commands

```bash
# Restart server
Ctrl + C (stop)
php spark serve (start)

# Clear cache
php spark cache:clear

# Check routes
php spark routes

# Check environment
php spark env

# Database migrate (jika ada)
php spark migrate
```

---

**Jika masih ada masalah, cek dokumentasi lengkap di:**
- README_PROJECT.md
- CARA_MENJALANKAN.md
- API_DOCUMENTATION.md
