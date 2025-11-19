# API Documentation - Katalog Laptop

## Base URL
```
http://localhost:8080/api
```

## Endpoints

### 1. Get All Laptops
**GET** `/laptops`

**Query Parameters:**
- `search` (optional) - Cari berdasarkan nama, brand, kategori, atau spesifikasi
- `kategori` (optional) - Filter berdasarkan kategori (gaming, working, slim)
- `brand` (optional) - Filter berdasarkan brand

**Response:**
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
      "gambar": "/images/rog_strix_g15.jpg",
      "created_at": "2025-11-19 02:07:03",
      "updated_at": null
    }
  ]
}
```

### 2. Get Laptop by ID
**GET** `/laptops/{id}`

**Response:**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "nama": "ROG Strix G15",
    "brand": "Asus",
    "kategori": "gaming",
    "harga": 22000000,
    "spesifikasi": "Ryzen 7, RTX 3060, 16GB RAM, 512GB SSD",
    "gambar": "/images/rog_strix_g15.jpg"
  }
}
```

### 3. Create Laptop
**POST** `/laptops`

**Request Body:**
```json
{
  "nama": "Asus TUF A15",
  "brand": "Asus",
  "kategori": "gaming",
  "harga": 15000000,
  "spesifikasi": "Ryzen 5, RTX 3050, 16GB RAM",
  "gambar": "/images/tuf_a15.jpg"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Laptop berhasil ditambahkan",
  "data": { ... }
}
```

### 4. Update Laptop
**PUT** `/laptops/{id}`

**Request Body:**
```json
{
  "nama": "Asus TUF A15 Updated",
  "harga": 16000000
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Laptop berhasil diupdate"
}
```

### 5. Delete Laptop
**DELETE** `/laptops/{id}`

**Response:**
```json
{
  "status": "success",
  "message": "Laptop berhasil dihapus"
}
```

## Testing API dengan cURL

### Get All Laptops
```bash
curl http://localhost:8080/api/laptops
```

### Search Laptops
```bash
curl "http://localhost:8080/api/laptops?search=asus&kategori=gaming"
```

### Get Laptop by ID
```bash
curl http://localhost:8080/api/laptops/1
```

### Create Laptop
```bash
curl -X POST http://localhost:8080/api/laptops \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Laptop Baru",
    "brand": "Asus",
    "kategori": "gaming",
    "harga": 20000000,
    "spesifikasi": "Intel i7, RTX 4060, 32GB RAM"
  }'
```

### Update Laptop
```bash
curl -X PUT http://localhost:8080/api/laptops/1 \
  -H "Content-Type: application/json" \
  -d '{"harga": 25000000}'
```

### Delete Laptop
```bash
curl -X DELETE http://localhost:8080/api/laptops/1
```

## Error Responses

### 404 Not Found
```json
{
  "status": 404,
  "error": 404,
  "messages": {
    "error": "Laptop tidak ditemukan"
  }
}
```

### 400 Bad Request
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
