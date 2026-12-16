<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Pengiriman Pesanan #<?= htmlspecialchars($pesanan['id_pesanan'] ?? '-') ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan') ?>">Pesanan</a></li>
                        <li class="breadcrumb-item active">Data Kirim</li>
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
                    <hr>
                    <?php if (!empty($pengiriman)) : ?>
                        <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? '-') ?></p>
                        <p><strong>Ekspedisi:</strong> <?= htmlspecialchars($pengiriman['ekspedisi'] ?? '-') ?></p>
                        <p><strong>No Resi:</strong> <?= htmlspecialchars($pengiriman['no_resi'] ?? '-') ?></p>
                    <?php else : ?>
                        <div class="alert alert-info">Belum ada data pengiriman.</div>
                    <?php endif; ?>

                    <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                    <a href="<?= base_url('admin/pesanan/input-kirim/' . ($pesanan['id_pesanan'] ?? '')) ?>" class="btn btn-primary">Input Pengiriman</a>
                </div>
            </div>
        </div>
    </section>
</div>