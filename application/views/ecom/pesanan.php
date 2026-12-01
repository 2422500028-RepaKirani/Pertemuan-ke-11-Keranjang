<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-4 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
    <div class="card shadow-sm mb-4">
        <!-- Header Kartu Pesanan -->
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-1 fw-bold text-secondary">Pesanan #<?= $order['id_pesanan'] ?></h5>
                <small class="text-muted">
                    Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                </small>
            </div>
            <span class="badge bg-primary rounded-pill px-3 py-2">
                <?= count($order['produk']) ?> jenis produk
            </span>
        </div>

        <!-- Isi Tabel Produk per Pesanan -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col" class="pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="<?= $item['gambar'] ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img rounded">
                                    <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                </div>
                            </td>
                            <td>Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?></td>
                            <td><?= $item['jumlah'] ?></td>
                            <td class="pe-4">Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Kartu (Total Pesanan & Tombol Status) -->
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <small class="text-muted d-block">Total Pesanan</small>
                <span class="fs-5 fw-bold text-primary">
                    Rp <?= number_format($order['total_pesanan'] ?? 0, 0, ',', '.') ?>
                </span>
            </div>
            <div>
                <button class="btn btn-secondary btn-sm px-3" disabled>
                    <i class="fas fa-check-circle me-1"></i> Sudah Bayar
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>