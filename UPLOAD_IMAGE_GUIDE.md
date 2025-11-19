# Upload Gambar Guide

Panduan lengkap fitur upload gambar untuk admin panel.

---

## Fitur Upload Gambar

### Lokasi Upload
- Folder: `public/uploads/laptops/`
- Akses URL: `http://localhost:8080/uploads/laptops/nama_file.jpg`

### Format yang Didukung
- JPG / JPEG
- PNG
- GIF
- WebP

### Ukuran Maksimal
- **2 MB** (2048 KB)

---

## Cara Upload Gambar

### 1. Tambah Laptop Baru
```
1. Login ke admin panel
2. Klik "Tambah Laptop Baru"
3. Isi form data laptop
4. Klik tombol "Choose File" di field "Upload Gambar"
5. Pilih gambar dari komputer (max 2MB)
6. Klik "Simpan"
7. Gambar akan otomatis diupload dan disimpan
```

### 2. Edit Laptop (Update Gambar)
```
1. Login ke admin panel
2. Klik "Edit" pada laptop yang ingin diubah
3. Lihat preview gambar saat ini (jika ada)
4. Untuk mengganti gambar:
   - Klik "Choose File"
   - Pilih gambar baru
   - Gambar lama akan otomatis dihapus
5. Untuk tidak mengubah gambar:
   - Biarkan field kosong
6. Klik "Update"
```

### 3. Hapus Laptop
```
- Saat laptop dihapus, gambar juga otomatis terhapus dari server
- Tidak perlu hapus manual
```

---

## Validasi Upload

### Validasi di Form Tambah
- Gambar **wajib** diupload
- Format harus image (JPG, PNG, GIF)
- Ukuran maksimal 2MB

### Validasi di Form Edit
- Gambar **opsional** (boleh kosong)
- Jika diisi, format harus image
- Ukuran maksimal 2MB

### Error Messages
```
❌ The gambar field is required.
❌ The gambar field must contain a valid uploaded file.
❌ The file size exceeds the maximum allowed size.
❌ The filetype you are attempting to upload is not allowed.
```

---

## Proses Upload

### Flow Tambah Laptop
```
1. User pilih gambar dari komputer
   ↓
2. Submit form
   ↓
3. Validasi file (format, size)
   ↓
4. Generate random filename (untuk keamanan)
   ↓
5. Move file ke public/uploads/laptops/
   ↓
6. Simpan path ke database: /uploads/laptops/random_name.jpg
   ↓
7. Redirect ke admin dengan pesan sukses
```

### Flow Update Laptop
```
1. User pilih gambar baru (opsional)
   ↓
2. Submit form
   ↓
3. Jika ada file baru:
   - Hapus gambar lama dari server
   - Upload gambar baru
   - Update path di database
4. Jika tidak ada file:
   - Tidak ubah field gambar
   ↓
5. Redirect ke admin dengan pesan sukses
```

### Flow Hapus Laptop
```
1. User klik "Hapus"
   ↓
2. Konfirmasi popup
   ↓
3. Hapus gambar dari server (jika ada)
   ↓
4. Hapus data dari database
   ↓
5. Redirect ke admin dengan pesan sukses
```

---

## Keamanan

### Random Filename
- Filename di-generate random oleh CodeIgniter
- Format: `1234567890abcdef.jpg`
- Mencegah file overwrite
- Mencegah path traversal attack

### Validasi File Type
- Cek MIME type file
- Hanya terima image files
- Reject executable files

### Validasi File Size
- Maksimal 2MB
- Mencegah upload file besar
- Hemat storage server

### .htaccess Protection
- File `.htaccess` di folder uploads
- Allow akses untuk view gambar
- Prevent directory listing

---

## Troubleshooting

### Error: File size exceeds maximum
```
Solusi:
- Compress gambar sebelum upload
- Gunakan tools: TinyPNG, Compressor.io
- Atau resize gambar ke ukuran lebih kecil
```

### Error: Filetype not allowed
```
Solusi:
- Pastikan file adalah gambar (JPG, PNG, GIF)
- Jangan upload file PDF, DOC, atau lainnya
- Convert file ke format image jika perlu
```

### Error: Failed to move uploaded file
```
Solusi:
- Cek folder public/uploads/laptops/ ada
- Cek permission folder (Linux/Mac: chmod 755)
- Restart server: php spark serve
```

### Gambar tidak muncul di website
```
Solusi:
- Cek path di database: /uploads/laptops/filename.jpg
- Cek file ada di: public/uploads/laptops/filename.jpg
- Cek .htaccess di folder uploads
- Clear browser cache
```

---

## Best Practices

### Untuk Admin
1. **Gunakan gambar berkualitas baik**
   - Resolusi: 800x600px atau 1200x800px
   - Format: JPG untuk foto, PNG untuk logo

2. **Compress gambar sebelum upload**
   - Gunakan TinyPNG atau Compressor.io
   - Target: < 500KB per gambar

3. **Gunakan nama file deskriptif** (sebelum upload)
   - Contoh: asus-rog-strix-g15.jpg
   - Bukan: IMG_1234.jpg

4. **Aspect ratio konsisten**
   - Gunakan aspect ratio yang sama untuk semua gambar
   - Contoh: 4:3 atau 16:9

### Untuk Developer
1. **Backup folder uploads** secara berkala
2. **Monitor disk space** server
3. **Implement image optimization** (resize otomatis)
4. **Add watermark** untuk proteksi copyright
5. **Implement CDN** untuk performa lebih baik

---

## Upgrade Features (Opsional)

### 1. Multiple Images
```php
// Upload multiple gambar per laptop
// Simpan sebagai gallery
```

### 2. Image Resize Otomatis
```php
// Resize gambar ke ukuran standar
// Generate thumbnail
```

### 3. Image Crop
```php
// Crop gambar sebelum upload
// Aspect ratio konsisten
```

### 4. Drag & Drop Upload
```javascript
// Drag and drop interface
// Preview sebelum upload
```

### 5. Progress Bar
```javascript
// Show upload progress
// Better UX
```

---

## Struktur Folder

```
public/
├── uploads/
│   ├── .htaccess          # Allow access
│   └── laptops/           # Folder gambar laptop
│       ├── abc123.jpg
│       ├── def456.png
│       └── ghi789.jpg
```

---

## Database Schema

```sql
-- Field gambar di tabel laptops
gambar VARCHAR(512)

-- Contoh value:
/uploads/laptops/1234567890abcdef.jpg
```

---

## Testing Upload

### Test Case 1: Upload Gambar Valid
```
1. Login admin
2. Tambah laptop baru
3. Upload gambar JPG (< 2MB)
4. Submit form
5. Expected: Sukses, gambar muncul di admin & website
```

### Test Case 2: Upload File Terlalu Besar
```
1. Login admin
2. Tambah laptop baru
3. Upload gambar > 2MB
4. Submit form
5. Expected: Error "File size exceeds maximum"
```

### Test Case 3: Upload File Bukan Gambar
```
1. Login admin
2. Tambah laptop baru
3. Upload file PDF
4. Submit form
5. Expected: Error "Filetype not allowed"
```

### Test Case 4: Update Gambar
```
1. Login admin
2. Edit laptop existing
3. Upload gambar baru
4. Submit form
5. Expected: Gambar lama terhapus, gambar baru muncul
```

### Test Case 5: Hapus Laptop dengan Gambar
```
1. Login admin
2. Hapus laptop yang ada gambarnya
3. Konfirmasi
4. Expected: Laptop & gambar terhapus dari server
```

---

## Tips Optimasi Gambar

### Tools Online
- **TinyPNG** - https://tinypng.com
- **Compressor.io** - https://compressor.io
- **Squoosh** - https://squoosh.app

### Tools Desktop
- **GIMP** (Free)
- **Photoshop** (Paid)
- **IrfanView** (Free)

### Command Line
```bash
# ImageMagick
convert input.jpg -resize 800x600 -quality 85 output.jpg

# JPEGoptim
jpegoptim --size=500k input.jpg
```

---

**Fitur upload gambar siap digunakan!**

Upload gambar langsung dari admin panel tanpa perlu FTP atau manual copy file.
