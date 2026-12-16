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
                    <h1>Struk Pesanan #<?= htmlspecialchars($pesanan['id_pesanan'] ?? '-') ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
                        <li class="breadcrumb-item active">Cetak Struk</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <p><strong>Tanggal:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($pembayaran['status'] ?? 'Menunggu Pembayaran') ?></p>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                $hitung = 0;
                                foreach ($items as $item) :
                                    $nama_item = $item['pd_nama'] ?? $item['nama_produk'] ?? $item['nama'] ?? '-';
                                    $sub = ((int) ($item['harga'] ?? 0)) * ((int) ($item['jumlah'] ?? 0));
                                    $hitung += $sub; ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($nama_item) ?></td>
                                        <td>Rp. <?= number_format($item['harga'] ?? 0) ?></td>
                                        <td><?= (int) ($item['jumlah'] ?? 0) ?></td>
                                        <td>Rp. <?= number_format($sub) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total</strong></td>
                                    <td><strong>Rp. <?= number_format($pesanan['total_pesanan'] ?? $hitung) ?></strong></td>
                                </tr>
                            </tfoot>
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