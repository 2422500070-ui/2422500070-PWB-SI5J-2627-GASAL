<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Pesanan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Pesanan</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><strong>Data Pesanan Pelanggan</strong></h3>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('message')) : ?>
                        <?= $this->session->flashdata('message') ?>
                    <?php endif ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama</th>
                                    <th>Item</th>
                                    <th>Total Pesanan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($list_pesanan)) : ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada data pesanan.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1;
                                    foreach ($list_pesanan as $pesanan) : ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td><?= htmlspecialchars($pesanan['tanggal_pesanan']) ?></td>
                                            <td><?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></td>
                                            <td>
                                                <?php if (!empty($pesanan['items'])) : ?>
                                                    <ul class="mb-0 pl-3">
                                                        <?php foreach ($pesanan['items'] as $item) : ?>
                                                            <?php $nama_item = $item['pd_nama'] ?? $item['nama_produk'] ?? $item['nama'] ?? '-'; ?>
                                                            <li><?= htmlspecialchars($nama_item) ?> - Rp. <?= number_format($item['harga'] ?? 0) ?> - Jumlah <?= (int)($item['jumlah'] ?? 0) ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else : ?>
                                                    <span class="text-muted">Tidak ada item.</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>Rp. <?= number_format($pesanan['total_pesanan'] ?? 0) ?></td>
                                            <td>
                                                <?php if (($pesanan['status_pembayaran'] ?? '') === 'Bayar'): ?>
                                                    <span class="badge bg-success">Bayar</span><br>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Menunggu Pembayaran</span><br>
                                                <?php endif; ?>

                                                <?php if (!empty($pesanan['pengiriman'])) : ?>
                                                    <span class="badge bg-info text-dark">Sudah Dikirim</span><br>
                                                    <small class="text-muted"><?= htmlspecialchars($pesanan['pengiriman']['ekspedisi'] ?? '-') ?> - <?= htmlspecialchars($pesanan['pengiriman']['no_resi'] ?? '-') ?> (<?= htmlspecialchars($pesanan['pengiriman']['tanggal_kirim'] ?? '-') ?>)</small>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Belum Dikirim</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-success">Cetak Struk</span></a>
                                                <?php if (($pesanan['status_pembayaran'] ?? '') === 'Bayar'): ?>
                                                    <?php if (!empty($pesanan['pengiriman'])) : ?>
                                                        <a href="<?= base_url('admin/pesanan/data-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-secondary">Data Kirim</span></a><br>
                                                        <a href="<?= base_url('admin/pesanan/cetak-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-warning">Cetak Kirim</span></a>
                                                        <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-primary">Ubah Pengiriman</span></a>
                                                    <?php else: ?>
                                                        <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']) ?>"><span class="badge bg-primary">Input Pengiriman</span></a>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php $no++;
                                    endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>