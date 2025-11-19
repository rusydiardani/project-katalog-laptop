# 💻 Website Katalog Laptop

Tugas Mata Kuliah Pemrograman Web - Website Katalog Laptop menggunakan CodeIgniter 4 dengan REST API

## 📋 Deskripsi Project

Website katalog laptop yang menampilkan berbagai jenis laptop dengan fitur pencarian, filter, dan detail produk. Project ini menggunakan CodeIgniter 4 sebagai framework dan menyediakan REST API untuk akses data.

## ✨ Fitur

### Website
- 🏠 **Halaman Home**: Menampilkan semua laptop dalam grid layout
- 🔍 **Pencarian**: Cari laptop berdasarkan nama, brand, kategori, atau spesifikasi
- 🎯 **Filter**: Filter berdasarkan kategori (Gaming, Working, Slim) dan brand
- 📱 **Detail Laptop**: Halaman detail dengan informasi lengkap
- 🔗 **Related Products**: Menampilkan laptop sejenis
- 📱 **Responsive Design**: Tampilan optimal di semua device

### API
- ✅ GET all laptops dengan search & filter
- ✅ GET laptop by ID
- ✅ POST create laptop
- ✅ PUT update laptop
- ✅ DELETE laptop

## 🗄️ Database

Database: `katalog_laptop`

### Tabel: `laptops`
- `id` - Primary key
- `nama` - Nama laptop
- `brand` - Brand laptop (Asus, Dell, Lenovo, Acer, dll)
- `kategori` - Kategori (gaming, working, slim)
- `harga` - Harga laptop
- `spesifikasi` - Spesifikasi detail
- `gambar` - Path gambar
- `created_at` - Timestamp
- `updated_at` - Timestamp

## 🚀 Cara Instalasi

### 1. Clone/Download Project
```bash
git clone [repository-url]
cd [project-folder]
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Database
1. Buat database `katalog_laptop` di MySQL
2. Import file `katalog_laptop.sql`

### 4. Konfigurasi Environment
Edit file `.env`:
```env
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = katalog_laptop
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 5. Jalankan Server
```bash
php spark serve
```

Akses: `http://localhost:8080`

## 📁 Struktur Project

```
app/
├── Controllers/
│   ├── Home.php                    # Controller website
│   └── Api/
│       └── LaptopApi.php          # Controller API
├── Models/
│   └── LaptopModel.php            # Model laptop
├── Views/
│   ├── layout/
│   │   ├── header.php             # Header template
│   │   └── footer.php             # Footer template
│   ├── home.php                   # Halaman home
│   └── detail.php                 # Halaman detail
└── Config/
    └── Routes.php                 # Routing

public/
├── css/
│   └── style.css                  # Custom CSS
└── images/                        # Folder gambar laptop

katalog_laptop.sql                 # Database dump
API_DOCUMENTATION.md               # Dokumentasi API
CARA_MENJALANKAN.md               # Panduan lengkap
```

## 🌐 Endpoints

### Website
- `GET /` - Halaman home
- `GET /laptop/{id}` - Detail laptop

### API
- `GET /api/laptops` - Get all laptops
- `GET /api/laptops/{id}` - Get laptop by ID
- `POST /api/laptops` - Create laptop
- `PUT /api/laptops/{id}` - Update laptop
- `DELETE /api/laptops/{id}` - Delete laptop

Lihat dokumentasi lengkap di [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

## 🧪 Testing

### Test Website
```bash
# Jalankan server
php spark serve

# Buka browser
http://localhost:8080
```

### Test API
```bash
# Get all laptops
curl http://localhost:8080/api/laptops

# Search
curl "http://localhost:8080/api/laptops?search=asus&kategori=gaming"

# Get by ID
curl http://localhost:8080/api/laptops/2

# Create (POST)
curl -X POST http://localhost:8080/api/laptops \
  -H "Content-Type: application/json" \
  -d '{"nama":"Test Laptop","brand":"Asus","kategori":"gaming","harga":20000000}'
```

## 📸 Screenshot

### Halaman Home
- Grid layout dengan card laptop
- Search bar dan filter
- Responsive design

### Halaman Detail
- Informasi lengkap laptop
- Harga dan spesifikasi
- Related products

## 🛠️ Teknologi

- **Framework**: CodeIgniter 4
- **Database**: MySQL
- **PHP**: 8.1+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **API**: RESTful API

## 📝 Catatan

- Gambar laptop menggunakan placeholder jika path tidak valid
- Untuk menambahkan gambar real, simpan di `public/images/`
- Database sudah include sample data
- API tidak memerlukan authentication (untuk development)

## 👨‍💻 Developer

Tugas Mata Kuliah Pemrograman Web

## 📄 License

MIT License - Lihat file [LICENSE](LICENSE)

---

**Happy Coding! 🚀**
