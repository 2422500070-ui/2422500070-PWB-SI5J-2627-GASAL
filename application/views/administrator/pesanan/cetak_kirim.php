<style>
    @media print {
        .no-print, .main-footer {
            display: none !important;
        }
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Surat Jalan Pesanan #<?= htmlspecialchars($pesanan['id_pesanan'] ?? '-') ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
                        <li class="breadcrumb-item active">Cetak Kirim</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
                    <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? '-') ?></p>
                    <p><strong>Ekspedisi:</strong> <?= htmlspecialchars($pengiriman['ekspedisi'] ?? '-') ?></p>
                    <p><strong>No Resi:</strong> <?= htmlspecialchars($pengiriman['no_resi'] ?? '-') ?></p>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($items as $item) :
                                    $nama_item = $item['pd_nama'] ?? $item['nama_produk'] ?? $item['nama'] ?? '-'; ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($nama_item) ?></td>
                                        <td><?= (int) ($item['jumlah'] ?? 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="no-print mt-3">
                        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                        <button onclick="window.print()" class="btn btn-success">Cetak</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>