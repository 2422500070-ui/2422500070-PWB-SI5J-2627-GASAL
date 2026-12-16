<style>
    .print-only {
        display: none;
    }

    @media print {
        .no-print, .main-footer, .content-header {
            display: none !important;
        }
        .print-only {
            display: block !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="content-wrapper">
    <section class="content-header no-print">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Laporan Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header no-print">
                    <h3 class="card-title"><strong>Filter Periode Laporan</strong></h3>
                </div>
                <div class="card-body">
                    <!-- Kop / Judul Laporan (Muncul saat dicetak) -->
                    <div class="print-only text-center mb-4">
                        <h3 class="mb-1"><strong>LAPORAN PENJUALAN</strong></h3>
                        <h5 class="mb-2">Toko Laptop ISB Atma Luhur</h5>
                        <?php if (!empty($tgl_mulai) && !empty($tgl_akhir)) : ?>
                            <p class="mb-0">Periode: <?= date('d-m-Y', strtotime($tgl_mulai)) ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)) ?></p>
                        <?php endif; ?>
                        <hr style="border-top: 2px solid #000;">
                    </div>

                    <!-- Form Filter (Disembunyikan saat dicetak) -->
                    <form method="post" class="row g-3 mb-4 align-items-end no-print">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">Tampil</button>
                            <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
                        </div>
                    </form>

                    <!-- Tabel Data Laporan -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama</th>
                                    <th>Total Pesanan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($list_laporan)) : ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php $no = 1;
                                    $total = 0;
                                    foreach ($list_laporan as $laporan) :
                                        $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td><?= htmlspecialchars($laporan['tanggal_pesanan']) ?></td>
                                            <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-') ?></td>
                                            <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0) ?></td>
                                        </tr>
                                    <?php $no++;
                                    endforeach; ?>
                                    <tr>
                                        <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                        <td><strong>Rp. <?= number_format($total) ?></strong></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bagian Pengesahan / TTD Owner (Muncul saat dicetak) -->
                    <div class="print-only mt-5">
                        <div class="row">
                            <div class="col-8"></div>
                            <div class="col-4 text-center">
                                <p class="mb-1">Pangkalpinang, <?= date('d-m-Y') ?></p>
                                <p class="mb-5">Mengetahui,<br><strong>Owner</strong></p>
                                <br>
                                <p class="mb-0"><strong>( ........................................ )</strong></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>