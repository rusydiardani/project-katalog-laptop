# Cara Menjalankan Website Katalog Laptop

## Persiapan

### 1. Import Database
1. Buka phpMyAdmin atau MySQL client
2. Buat database baru dengan nama `katalog_laptop`
3. Import file `katalog_laptop.sql` yang ada di root folder

### 2. Konfigurasi Database
Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
database.default.hostname = localhost
database.default.database = katalog_laptop
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 3. Install Dependencies (jika belum)
```bash
composer install
```

## Menjalankan Aplikasi

### Menggunakan PHP Built-in Server
```bash
php spark serve
```

Aplikasi akan berjalan di: `http://localhost:8080`

### Menggunakan XAMPP/WAMP
1. Copy folder project ke `htdocs` (XAMPP) atau `www` (WAMP)
2. Akses melalui browser: `http://localhost/nama-folder-project`

## Fitur Website

### 1. Halaman Home
- URL: `http://localhost:8080/`
- Menampilkan semua laptop dalam bentuk grid
- Fitur pencarian berdasarkan keyword
- Filter berdasarkan kategori (Gaming, Working, Slim)
- Filter berdasarkan brand (Asus, Dell, Lenovo, Acer)

### 2. Halaman Detail Laptop
- URL: `http://localhost:8080/laptop/{id}`
- Menampilkan detail lengkap laptop
- Menampilkan laptop sejenis (related products)

### 3. API Endpoints
- URL: `http://localhost:8080/api/laptops`
- Lihat dokumentasi lengkap di file `API_DOCUMENTATION.md`

## Testing

### Test Website
1. Buka browser dan akses `http://localhost:8080`
2. Coba fitur pencarian dengan keyword "asus"
3. Coba filter berdasarkan kategori "gaming"
4. Klik salah satu laptop untuk melihat detail

### Test API
```bash
# Get all laptops
curl http://localhost:8080/api/laptops

# Search laptops
curl "http://localhost:8080/api/laptops?search=asus"

# Get laptop by ID
curl http://localhost:8080/api/laptops/2
```

## Struktur File

```
app/
├── Controllers/
│   ├── Home.php              # Controller untuk website
│   └── Api/
│       └── LaptopApi.php     # Controller untuk API
├── Models/
│   └── LaptopModel.php       # Model untuk tabel laptops
└── Views/
    ├── layout/
    │   ├── header.php        # Header template
    │   └── footer.php        # Footer template
    ├── home.php              # Halaman home
    └── detail.php            # Halaman detail laptop
```

## Troubleshooting

### Error: Database connection failed
- Pastikan MySQL sudah running
- Cek konfigurasi di file `.env`
- Pastikan database `katalog_laptop` sudah dibuat dan diimport

### Error: 404 Not Found
- Pastikan file `.htaccess` ada di folder `public`
- Cek konfigurasi `app.baseURL` di `.env`

### Gambar tidak muncul
- Gambar menggunakan placeholder jika path tidak valid
- Untuk menambahkan gambar real, simpan di folder `public/images/`
