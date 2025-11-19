<?= $this->include('layout/header') ?>

<div class="container">
    <div class="detail-container">
        <div class="detail-image">
            <?php if (!empty($laptop['gambar'])): ?>
                <img src="<?= base_url($laptop['gambar']) ?>" alt="<?= esc($laptop['nama']) ?>" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
            <?php else: ?>
                <img src="https://via.placeholder.com/600x400?text=No+Image" alt="<?= esc($laptop['nama']) ?>">
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <span class="kategori-badge"><?= esc($laptop['kategori']) ?></span>
            <h1><?= esc($laptop['nama']) ?></h1>
            
            <?php if (!empty($laptop['brand'])): ?>
                <p class="brand"><strong>Brand:</strong> <?= esc($laptop['brand']) ?></p>
            <?php endif; ?>

            <div class="price-box">
                <span class="price-label">Harga:</span>
                <span class="price">Rp <?= number_format($laptop['harga'], 0, ',', '.') ?></span>
            </div>

            <div class="specs-box">
                <h3>Spesifikasi:</h3>
                <p><?= nl2br(esc($laptop['spesifikasi'] ?? 'Tidak ada spesifikasi')) ?></p>
            </div>

            <div class="action-buttons">
                <a href="<?= base_url() ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <?php if (!empty($related)): ?>
        <div class="related-section">
            <h2>Laptop Sejenis</h2>
            <div class="laptop-grid">
                <?php foreach ($related as $item): ?>
                    <div class="laptop-card">
                        <div class="laptop-image">
                            <?php if (!empty($item['gambar'])): ?>
                                <img src="<?= base_url($item['gambar']) ?>" alt="<?= esc($item['nama']) ?>" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200?text=No+Image" alt="<?= esc($item['nama']) ?>">
                            <?php endif; ?>
                        </div>
                        <div class="laptop-info">
                            <span class="kategori-badge"><?= esc($item['kategori']) ?></span>
                            <h3><?= esc($item['nama']) ?></h3>
                            <p class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                            <a href="<?= base_url('laptop/' . $item['id']) ?>" class="btn btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 3rem;
    }

    .detail-image {
        background: #f5f5f5;
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-image img {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 10px;
    }

    .detail-info h1 {
        font-size: 2rem;
        margin: 1rem 0;
        color: #333;
    }

    .brand {
        color: #666;
        margin: 0.5rem 0;
    }

    .price-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1.5rem 0;
    }

    .price-label {
        display: block;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .price {
        font-size: 2rem;
        font-weight: bold;
    }

    .specs-box {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1.5rem 0;
    }

    .specs-box h3 {
        margin-bottom: 1rem;
        color: #333;
    }

    .specs-box p {
        line-height: 1.8;
        color: #666;
    }

    .action-buttons {
        margin-top: 2rem;
    }

    .related-section {
        margin-top: 3rem;
    }

    .related-section h2 {
        margin-bottom: 2rem;
        color: #333;
    }

    .laptop-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
    }

    .laptop-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        display: flex;
        flex-direction: column;
    }

    .laptop-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .laptop-image {
        width: 100%;
        height: 180px;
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
        flex: 1;
    }

    .kategori-badge {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-size: 0.8rem;
        text-transform: uppercase;
        width: fit-content;
        margin-bottom: 0.5rem;
    }

    .laptop-info h3 {
        margin: 0.5rem 0;
        font-size: 1.05rem;
        min-height: 2.5rem;
        line-height: 1.3;
    }

    .laptop-info .price {
        font-size: 1.1rem;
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

    @media (max-width: 768px) {
        .detail-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<?= $this->include('layout/footer') ?>
