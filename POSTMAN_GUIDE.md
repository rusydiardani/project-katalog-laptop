# Panduan Testing API dengan Postman

Panduan lengkap cara test REST API Katalog Laptop menggunakan Postman.

---

## Persiapan

### 1. Install Postman
- Download: https://www.postman.com/downloads/
- Atau gunakan Postman Web: https://web.postman.com/

### 2. Jalankan Server
```bash
php spark serve
```
Server akan berjalan di: `http://localhost:8080`

---

## Base URL

```
http://localhost:8080/api
```

---

## 1. GET All Laptops

### Request
- **Method:** `GET`
- **URL:** `http://localhost:8080/api/laptops`
- **Headers:** Tidak perlu

### Langkah di Postman:
1. Buat request baru
2. Pilih method: `GET`
3. Masukkan URL: `http://localhost:8080/api/laptops`
4. Klik **Send**

### Response (Success):
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "nama": "ROG Strix G15",
            "brand": "Asus",
            "kategori": "gaming",
            "harga": 22000000,
            "spesifikasi": "Ryzen 7, RTX 3060, 16GB RAM, 512GB SSD",
            "gambar": "/uploads/laptops/abc123.jpg",
            "created_at": "2025-11-19 02:07:03",
            "updated_at": null
        }
    ]
}
```

---

## 2. GET All Laptops dengan Search

### Request
- **Method:** `GET`
- **URL:** `http://localhost:8080/api/laptops?search=asus`
- **Query Parameters:**
  - `search` = `asus`

### Langkah di Postman:
1. Method: `GET`
2. URL: `http://localhost:8080/api/laptops`
3. Tab **Params**, tambahkan:
   - Key: `search`
   - Value: `asus`
4. Klik **Send**

### Response:
```json
{
    "status": "success",
    "data": [
        // Hanya laptop yang mengandung kata "asus"
    ]
}
```

---

## 3. GET All Laptops dengan Filter Kategori

### Request
- **Method:** `GET`
- **URL:** `http://localhost:8080/api/laptops?kategori=gaming`
- **Query Parameters:**
  - `kategori` = `gaming`

### Langkah di Postman:
1. Method: `GET`
2. URL: `http://localhost:8080/api/laptops`
3. Tab **Params**, tambahkan:
   - Key: `kategori`
   - Value: `gaming`
4. Klik **Send**

### Response:
```json
{
    "status": "success",
    "data": [
        // Hanya laptop kategori gaming
    ]
}
```

---

## 4. GET All Laptops dengan Multiple Filters

### Request
- **Method:** `GET`
- **URL:** `http://localhost:8080/api/laptops?kategori=gaming&brand=asus`
- **Query Parameters:**
  - `kategori` = `gaming`
  - `brand` = `asus`

### Langkah di Postman:
1. Method: `GET`
2. URL: `http://localhost:8080/api/laptops`
3. Tab **Params**, tambahkan:
   - Key: `kategori`, Value: `gaming`
   - Key: `brand`, Value: `asus`
4. Klik **Send**

---

## 5. GET Laptop by ID

### Request
- **Method:** `GET`
- **URL:** `http://localhost:8080/api/laptops/2`

### Langkah di Postman:
1. Method: `GET`
2. URL: `http://localhost:8080/api/laptops/2`
3. Klik **Send**

### Response (Success):
```json
{
    "status": "success",
    "data": {
        "id": 2,
        "nama": "Dell XPS 13",
        "brand": "Dell",
        "kategori": "slim",
        "harga": 18500000,
        "spesifikasi": "Intel i7, Intel Iris Xe, 16GB RAM, 512GB SSD",
        "gambar": "/images/dell_xps13.jpg",
        "created_at": "2025-11-19 02:07:03",
        "updated_at": null
    }
}
```

### Response (Not Found):
```json
{
    "status": 404,
    "error": 404,
    "messages": {
        "error": "Laptop tidak ditemukan"
    }
}
```

---

## 6. POST Create Laptop

### Request
- **Method:** `POST`
- **URL:** `http://localhost:8080/api/laptops`
- **Headers:**
  - `Content-Type: application/json`
- **Body (JSON):**

```json
{
    "nama": "Asus TUF Gaming A15",
    "brand": "Asus",
    "kategori": "gaming",
    "harga": 15000000,
    "spesifikasi": "Ryzen 5, RTX 3050, 16GB RAM, 512GB SSD",
    "gambar": "/uploads/laptops/tuf_a15.jpg"
}
```

### Langkah di Postman:
1. Method: `POST`
2. URL: `http://localhost:8080/api/laptops`
3. Tab **Headers**, tambahkan:
   - Key: `Content-Type`
   - Value: `application/json`
4. Tab **Body**, pilih **raw** dan **JSON** (dropdown di kanan)
5. Paste JSON di atas
6. Klik **Send**

**PENTING:** 
- Pastikan pilih **JSON** di dropdown Body (bukan Text)
- Header `Content-Type: application/json` harus ada
- Body harus valid JSON format

### Response (Success):
```json
{
    "status": 201,
    "error": null,
    "messages": {
        "success": "Laptop berhasil ditambahkan"
    },
    "data": {
        "nama": "Asus TUF Gaming A15",
        "brand": "Asus",
        "kategori": "gaming",
        "harga": 15000000,
        "spesifikasi": "Ryzen 5, RTX 3050, 16GB RAM, 512GB SSD",
        "gambar": "/uploads/laptops/tuf_a15.jpg"
    }
}
```

### Response (Validation Error):
```json
{
    "status": 400,
    "error": 400,
    "messages": {
        "nama": "Field nama harus diisi",
        "harga": "Field harga harus berupa angka"
    }
}
```

---

## 7. PUT Update Laptop

### Request
- **Method:** `PUT`
- **URL:** `http://localhost:8080/api/laptops/2`
- **Headers:**
  - `Content-Type: application/json`
- **Body (JSON):**

```json
{
    "harga": 25000000,
    "spesifikasi": "Intel i7, Intel Iris Xe, 32GB RAM, 1TB SSD"
}
```

### Langkah di Postman:
1. Method: `PUT`
2. URL: `http://localhost:8080/api/laptops/2`
3. Tab **Headers**, tambahkan:
   - Key: `Content-Type`
   - Value: `application/json`
4. Tab **Body**, pilih **raw** dan **JSON**
5. Paste JSON (hanya field yang ingin diubah)
6. Klik **Send**

### Response (Success):
```json
{
    "status": 200,
    "error": null,
    "messages": {
        "success": "Laptop berhasil diupdate"
    }
}
```

---

## 8. DELETE Laptop

### Request
- **Method:** `DELETE`
- **URL:** `http://localhost:8080/api/laptops/10`

### Langkah di Postman:
1. Method: `DELETE`
2. URL: `http://localhost:8080/api/laptops/10`
3. Klik **Send**

### Response (Success):
```json
{
    "status": 200,
    "error": null,
    "messages": {
        "success": "Laptop berhasil dihapus"
    }
}
```

### Response (Not Found):
```json
{
    "status": 404,
    "error": 404,
    "messages": {
        "error": "Laptop tidak ditemukan"
    }
}
```

---

## Membuat Collection di Postman

### 1. Buat Collection Baru
1. Klik **Collections** di sidebar
2. Klik tombol **+** atau **New Collection**
3. Nama: `Katalog Laptop API`

### 2. Tambahkan Request ke Collection
1. Buat request baru
2. Klik **Save**
3. Pilih collection: `Katalog Laptop API`
4. Beri nama request, contoh: `Get All Laptops`

### 3. Struktur Collection
```
Katalog Laptop API
├── Get All Laptops
├── Get Laptops - Search
├── Get Laptops - Filter Gaming
├── Get Laptop by ID
├── Create Laptop
├── Update Laptop
└── Delete Laptop
```

---

## Environment Variables (Opsional)

### 1. Buat Environment
1. Klik icon gear di kanan atas
2. Klik **Add**
3. Nama: `Local Development`

### 2. Tambahkan Variables
- Variable: `base_url`
- Initial Value: `http://localhost:8080`
- Current Value: `http://localhost:8080`

### 3. Gunakan di Request
URL: `{{base_url}}/api/laptops`

---

## Tips Testing

### 1. Save Response as Example
- Setelah request berhasil, klik **Save Response**
- Pilih **Save as example**
- Berguna untuk dokumentasi

### 2. Test Scripts
Tab **Tests**, tambahkan script untuk auto-test:

```javascript
// Test status code
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

// Test response time
pm.test("Response time is less than 500ms", function () {
    pm.expect(pm.response.responseTime).to.be.below(500);
});

// Test response body
pm.test("Response has data", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.status).to.eql("success");
    pm.expect(jsonData.data).to.be.an('array');
});
```

### 3. Pre-request Scripts
Tab **Pre-request Script**, untuk setup sebelum request:

```javascript
// Set timestamp
pm.environment.set("timestamp", new Date().getTime());
```

---

## Troubleshooting

### Error: Could not get response
```
Solusi:
- Pastikan server running: php spark serve
- Cek URL benar: http://localhost:8080
- Cek firewall tidak block port 8080
```

### Error: 404 Not Found
```
Solusi:
- Cek URL endpoint benar
- Cek routes: php spark routes
- Pastikan ID laptop ada di database
```

### Error: 500 Internal Server Error
```
Solusi:
- Cek error di terminal server
- Cek database connection
- Cek log: writable/logs/
```

### Error: CSRF Token Mismatch
```
Solusi:
- API tidak perlu CSRF token
- Pastikan menggunakan endpoint /api/laptops
- Bukan endpoint web /admin
```

### Error: The provided JSON format is not supported
```
Solusi:
- Pastikan Header Content-Type: application/json
- Pastikan Body format adalah JSON (bukan Text)
- Pastikan JSON valid (gunakan JSON validator)
- Di Postman: Body → raw → pilih JSON di dropdown
```

### Error: Invalid JSON format
```
Solusi:
- Cek JSON syntax (kurung kurawal, koma, quotes)
- Gunakan JSON validator online
- Pastikan tidak ada trailing comma
- Pastikan semua string pakai double quotes (")
```

---

## Export/Import Collection

### Export Collection
1. Klik titik tiga di collection
2. Pilih **Export**
3. Pilih format: Collection v2.1
4. Save file JSON

### Import Collection
1. Klik **Import** di Postman
2. Pilih file JSON
3. Collection akan muncul di sidebar

---

## Contoh Request Lengkap

### GET All Laptops
```
GET http://localhost:8080/api/laptops
```

### GET with Search
```
GET http://localhost:8080/api/laptops?search=asus&kategori=gaming
```

### POST Create
```
POST http://localhost:8080/api/laptops
Content-Type: application/json

{
    "nama": "Test Laptop",
    "brand": "Asus",
    "kategori": "gaming",
    "harga": 20000000,
    "spesifikasi": "Test specs",
    "gambar": "/uploads/test.jpg"
}
```

### PUT Update
```
PUT http://localhost:8080/api/laptops/2
Content-Type: application/json

{
    "harga": 25000000
}
```

### DELETE
```
DELETE http://localhost:8080/api/laptops/10
```

---

## Video Tutorial (Langkah-langkah)

### 1. Test GET All Laptops
1. Buka Postman
2. New Request
3. Method: GET
4. URL: http://localhost:8080/api/laptops
5. Send
6. Lihat response

### 2. Test POST Create
1. New Request
2. Method: POST
3. URL: http://localhost:8080/api/laptops
4. Headers → Add: Content-Type: application/json
5. Body → raw → JSON
6. Paste JSON data
7. Send
8. Lihat response

### 3. Test PUT Update
1. New Request
2. Method: PUT
3. URL: http://localhost:8080/api/laptops/2
4. Headers → Add: Content-Type: application/json
5. Body → raw → JSON
6. Paste JSON (field yang diubah)
7. Send
8. Lihat response

### 4. Test DELETE
1. New Request
2. Method: DELETE
3. URL: http://localhost:8080/api/laptops/10
4. Send
5. Lihat response

---

## Kesimpulan

Postman sangat berguna untuk:
- ✅ Test API tanpa perlu coding
- ✅ Debug response dan error
- ✅ Dokumentasi API
- ✅ Share collection dengan tim
- ✅ Automated testing

**Happy Testing! 🚀**
