# 🔧 Admin Panel Guide

Panduan lengkap menggunakan Admin Panel untuk mengelola data laptop.

---

## 🌐 Akses Admin Panel

**URL:** `http://localhost:8080/admin`

Atau klik tombol **"Admin"** di navbar website.

---

## ✨ Fitur Admin Panel

### 1. 📋 Halaman Utama Admin
**URL:** `/admin`

**Fitur:**
- ✅ Melihat semua data laptop dalam bentuk tabel
- ✅ Informasi lengkap: ID, Gambar, Nama, Brand, Kategori, Harga
- ✅ Tombol aksi: Edit dan Hapus untuk setiap laptop
- ✅ Tombol "Tambah Laptop Baru"
- ✅ Notifikasi sukses setelah operasi CRUD

**Screenshot Tabel:**
```
| ID | Gambar | Nama           | Brand | Kategori | Harga          | Aksi        |
|----|--------|----------------|-------|----------|----------------|-------------|
| 1  | [img]  | ROG Strix G15  | Asus  | gaming   | Rp 22.000.000  | Edit Hapus  |
| 2  | [img]  | Dell XPS 13    | Dell  | slim     | Rp 18.500.000  | Edit Hapus  |
```

---

### 2. ➕ Tambah Laptop Baru
**URL:** `/admin/create`

**Form Input:**
- **Nama Laptop** * (required) - Nama lengkap laptop
- **Brand** - Brand/merk laptop (Asus, Dell, Lenovo, dll)
- **Kategori** * (required) - Pilih: Gaming, Working, atau Slim
- **Harga** * (required) - Harga dalam Rupiah (angka saja)
- **Spesifikasi** - Detail spesifikasi (processor, RAM, storage, dll)
- **Path Gambar** - Path gambar (contoh: /images/laptop.jpg)

**Contoh Input:**
```
Nama: Asus TUF Gaming A15
Brand: Asus
Kategori: gaming
Harga: 15000000
Spesifikasi: Ryzen 5, RTX 3050, 16GB RAM, 512GB SSD
Gambar: /images/tuf_a15.jpg
```

**Tombol:**
- 💾 **Simpan** - Menyimpan data laptop baru
- ← **Batal** - Kembali ke halaman admin tanpa menyimpan

---

### 3. ✏️ Edit Laptop
**URL:** `/admin/edit/{id}`

**Fitur:**
- Form sudah terisi dengan data laptop yang akan diedit
- Semua field bisa diubah
- Validasi sama seperti form tambah

**Tombol:**
- 💾 **Update** - Menyimpan perubahan
- ← **Batal** - Kembali tanpa menyimpan perubahan

---

### 4. 🗑️ Hapus Laptop
**URL:** `/admin/delete/{id}`

**Cara:**
1. Klik tombol **"Hapus"** di tabel
2. Konfirmasi popup: "Yakin ingin menghapus laptop ini?"
3. Klik **OK** untuk menghapus, **Cancel** untuk batal
4. Data akan terhapus permanen dari database

---

## 🎯 Workflow Admin

### Menambah Laptop Baru
```
1. Akses /admin
2. Klik "Tambah Laptop Baru"
3. Isi form dengan lengkap
4. Klik "Simpan"
5. Redirect ke /admin dengan notifikasi sukses
```

### Mengedit Laptop
```
1. Akses /admin
2. Klik "Edit" pada laptop yang ingin diubah
3. Ubah data yang diperlukan
4. Klik "Update"
5. Redirect ke /admin dengan notifikasi sukses
```

### Menghapus Laptop
```
1. Akses /admin
2. Klik "Hapus" pada laptop yang ingin dihapus
3. Konfirmasi popup
4. Redirect ke /admin dengan notifikasi sukses
```

---

## 📸 Upload Gambar

### Cara Upload Gambar Laptop:

1. **Simpan gambar** di folder `public/images/`
   ```
   public/
   └── images/
       ├── asus_rog.jpg
       ├── dell_xps.jpg
       └── lenovo_thinkpad.jpg
   ```

2. **Input path** di form admin:
   ```
   /images/asus_rog.jpg
   ```

3. **Gambar akan muncul** di website dan admin panel

### Tips Gambar:
- Format: JPG, PNG, WebP
- Ukuran: Maksimal 1MB (untuk performa)
- Resolusi: 800x600px atau 1200x800px
- Nama file: gunakan huruf kecil, tanpa spasi (gunakan underscore)

---

## ✅ Validasi Form

### Field Required:
- ✅ Nama Laptop (minimal 3 karakter)
- ✅ Kategori (harus dipilih)
- ✅ Harga (harus angka)

### Field Optional:
- Brand
- Spesifikasi
- Gambar

### Error Messages:
```
❌ Field nama harus diisi
❌ Field nama minimal 3 karakter
❌ Field kategori harus dipilih
❌ Field harga harus berupa angka
```

---

## 🎨 Tampilan Admin Panel

### Design Features:
- ✅ Gradient purple theme (sama dengan website)
- ✅ Responsive table
- ✅ Hover effect pada row tabel
- ✅ Badge kategori dengan warna
- ✅ Thumbnail gambar di tabel
- ✅ Alert notifikasi sukses
- ✅ Tombol dengan icon

### Color Scheme:
- Primary: Purple gradient (#667eea → #764ba2)
- Success: Green (#d4edda)
- Warning: Yellow (#ffc107)
- Danger: Red (#dc3545)

---

## 🔒 Keamanan

### CSRF Protection:
- Semua form dilindungi dengan CSRF token
- Token otomatis di-generate oleh CodeIgniter

### Input Validation:
- Server-side validation untuk semua input
- XSS protection dengan `esc()` function
- SQL injection protection dengan Query Builder

---

## 📊 Statistik & Info

### Data yang Ditampilkan:
- Total laptop di database
- Informasi lengkap setiap laptop
- Thumbnail gambar
- Format harga Rupiah

### Sorting & Filter:
- Default: Urut berdasarkan ID (terbaru di bawah)
- Bisa dikembangkan: Filter kategori, search, pagination

---

## 🐛 Troubleshooting

### Error: 404 Not Found
```bash
# Pastikan routes sudah benar
php spark routes | grep admin

# Restart server
php spark serve
```

### Error: CSRF Token Mismatch
```bash
# Clear browser cache
# Atau disable CSRF di development (tidak recommended)
```

### Gambar tidak muncul
```bash
# Cek path gambar benar: /images/nama_file.jpg
# Cek file ada di: public/images/nama_file.jpg
# Cek permission folder (Linux/Mac)
```

---

## 💡 Tips & Best Practices

1. **Backup database** sebelum hapus data massal
2. **Gunakan nama file gambar** yang deskriptif
3. **Isi spesifikasi** dengan lengkap untuk SEO
4. **Test di website** setelah tambah/edit data
5. **Gunakan brand** yang konsisten (Asus, bukan ASUS atau asus)

---

## 🚀 Fitur Lanjutan (Opsional)

Bisa dikembangkan:
- [ ] Login admin dengan username/password
- [ ] Upload gambar langsung dari form
- [ ] Pagination untuk data banyak
- [ ] Search & filter di admin panel
- [ ] Export data ke Excel/CSV
- [ ] Bulk delete
- [ ] Activity log
- [ ] Dashboard dengan statistik

---

## 📞 URL Admin

| Halaman | URL | Method |
|---------|-----|--------|
| List Laptop | /admin | GET |
| Form Tambah | /admin/create | GET |
| Simpan Baru | /admin/store | POST |
| Form Edit | /admin/edit/{id} | GET |
| Update | /admin/update/{id} | POST |
| Hapus | /admin/delete/{id} | GET |

---

**Admin Panel siap digunakan! 🎉**

Akses: `http://localhost:8080/admin`
