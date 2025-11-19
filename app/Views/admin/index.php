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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: white;
            font-size: 1.8rem;
        }

        .navbar div {
            display: flex;
            gap: 1rem;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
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
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        tbody tr {
            border-bottom: 1px solid #dee2e6;
        }

        .laptop-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .kategori-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Admin Panel - Katalog Laptop</h1>
        <div>
            <a href="<?= base_url() ?>">Kembali ke Website</a>
            <a href="<?= base_url('logout') ?>" style="background: rgba(255,255,255,0.2);">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="header-section">
            <div>
                <h2>Kelola Data Laptop</h2>
                <p style="color: #666; margin-top: 0.5rem;">Selamat datang, <?= session()->get('admin_username') ?>!</p>
            </div>
            <a href="<?= base_url('admin/create') ?>" class="btn btn-primary">+ Tambah Laptop Baru</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Brand</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laptops)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem;">
                                Belum ada data laptop
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($laptops as $laptop): ?>
                            <tr>
                                <td><?= $laptop['id'] ?></td>
                                <td>
                                    <?php if (!empty($laptop['gambar'])): ?>
                                        <img src="<?= base_url($laptop['gambar']) ?>" alt="<?= esc($laptop['nama']) ?>" class="laptop-image" onerror="this.src='https://via.placeholder.com/80x60?text=No+Image'">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/80x60?text=No+Image" alt="No Image" class="laptop-image">
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($laptop['nama']) ?></td>
                                <td><?= esc($laptop['brand'] ?? '-') ?></td>
                                <td><span class="kategori-badge"><?= esc($laptop['kategori']) ?></span></td>
                                <td>Rp <?= number_format($laptop['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="<?= base_url('admin/edit/' . $laptop['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="<?= base_url('admin/delete/' . $laptop['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus laptop ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
