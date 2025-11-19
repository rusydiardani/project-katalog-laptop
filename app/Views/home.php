<?= $this->include('layout/header') ?>

<div class="container">
    <!-- Search Bar -->
    <div class="search-bar">
        <form action="<?= base_url() ?>" method="get" class="search-form">
            <input type="text" name="search" placeholder="Cari laptop..." value="<?= esc($keyword ?? '') ?>">
            
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="gaming" <?= ($kategori ?? '') == 'gaming' ? 'selected' : '' ?>>Gaming</option>
                <option value="working" <?= ($kategori ?? '') == 'working' ? 'selected' : '' ?>>Working</option>
                <option value="slim" <?= ($kategori ?? '') == 'slim' ? 'selected' : '' ?>>Slim</option>
            </select>

            <select name="brand">
                <option value="">Semua Brand</option>
                <option value="Asus" <?= ($brand ?? '') == 'Asus' ? 'selected' : '' ?>>Asus</option>
                <option value="Dell" <?= ($brand ?? '') == 'Dell' ? 'selected' : '' ?>>Dell</option>
                <option value="Lenovo" <?= ($brand ?? '') == 'Lenovo' ? 'selected' : '' ?>>Lenovo</option>
                <option value="Acer" <?= ($brand ?? '') == 'Acer' ? 'selected' : '' ?>>Acer</option>
            </select>

            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="<?= base_url() ?>" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Laptop Grid -->
    <div class="laptop-grid">
        <?php if (empty($laptops)): ?>
            <div class="no-results">
                <h2>Tidak ada laptop ditemukan</h2>
                <p>Coba ubah filter pencarian Anda</p>
            </div>
        <?php else: ?>
            <?php foreach ($laptops as $laptop): ?>
                <div class="laptop-card">
                    <div class="laptop-image">
                        <?php if (!empty($laptop['gambar'])): ?>
                            <img src="<?= base_url($laptop['gambar']) ?>" alt="<?= esc($laptop['nama']) ?>" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=No+Image" alt="<?= esc($laptop['nama']) ?>">
                        <?php endif; ?>
                    </div>
                    <div class="laptop-info">
                        <span class="kategori-badge"><?= esc($laptop['kategori']) ?></span>
                        <h3><?= esc($laptop['nama']) ?></h3>
                        <?php if (!empty($laptop['brand'])): ?>
                            <p class="brand">Brand: <?= esc($laptop['brand']) ?></p>
                        <?php endif; ?>
                        <p class="specs"><?= esc(substr($laptop['spesifikasi'] ?? '', 0, 80)) ?>...</p>
                        <p class="price">Rp <?= number_format($laptop['harga'], 0, ',', '.') ?></p>
                        <a href="<?= base_url('laptop/' . $laptop['id']) ?>" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .laptop-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
    }

    .laptop-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }

    .laptop-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .laptop-image {
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .laptop-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 0.5rem;
    }

    .laptop-info {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .kategori-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        width: fit-content;
    }

    .laptop-info h3 {
        margin: 0.5rem 0;
        color: #333;
        font-size: 1.1rem;
        min-height: 2.5rem;
        line-height: 1.3;
    }

    .brand {
        color: #666;
        font-size: 0.85rem;
        margin: 0.3rem 0;
    }

    .specs {
        color: #666;
        font-size: 0.85rem;
        margin: 0.5rem 0;
        line-height: 1.5;
        min-height: 3rem;
    }

    .price {
        font-size: 1.2rem;
        font-weight: bold;
        color: #667eea;
        margin: 0.8rem 0;
    }

    .laptop-info .btn {
        width: 100%;
        text-align: center;
        margin-top: auto;
        padding: 0.7rem 1rem;
        font-size: 0.9rem;
        text-decoration: none;
        display: block;
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 10px;
        grid-column: 1 / -1;
    }

    .no-results h2 {
        color: #666;
        margin-bottom: 1rem;
    }
</style>

<?= $this->include('layout/footer') ?>
