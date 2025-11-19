<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            color: white;
            font-size: 1.8rem;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 0.3rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            margin-right: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .form-actions {
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Tambah Laptop Baru</h1>
    </nav>

    <div class="container">
        <div class="form-container">
            <form action="<?= base_url('admin/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="nama">Nama Laptop *</label>
                    <input type="text" id="nama" name="nama" value="<?= old('nama') ?>" required>
                    <?php if (session('errors.nama')): ?>
                        <div class="error"><?= session('errors.nama') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="brand">Brand</label>
                    <input type="text" id="brand" name="brand" value="<?= old('brand') ?>" placeholder="Contoh: Asus, Dell, Lenovo">
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="gaming" <?= old('kategori') == 'gaming' ? 'selected' : '' ?>>Gaming</option>
                        <option value="working" <?= old('kategori') == 'working' ? 'selected' : '' ?>>Working</option>
                        <option value="slim" <?= old('kategori') == 'slim' ? 'selected' : '' ?>>Slim</option>
                    </select>
                    <?php if (session('errors.kategori')): ?>
                        <div class="error"><?= session('errors.kategori') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp) *</label>
                    <input type="number" id="harga" name="harga" value="<?= old('harga') ?>" placeholder="Contoh: 15000000" required>
                    <?php if (session('errors.harga')): ?>
                        <div class="error"><?= session('errors.harga') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="spesifikasi">Spesifikasi</label>
                    <textarea id="spesifikasi" name="spesifikasi" placeholder="Contoh: Intel i7, RTX 4060, 16GB RAM, 512GB SSD"><?= old('spesifikasi') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="gambar">Upload Gambar</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <small style="color: #666;">Format: JPG, PNG, GIF (Max: 2MB)</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('admin') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
