<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Penjualan Motor'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-4"><?= esc($title ?? 'Laporan Penjualan Motor'); ?></h3>

    <!-- FORM FILTER MERK (METODE GET) -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="<?= base_url('laporan'); ?>" class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label fw-bold">Pilih Merk Kendaraan</label>
                    <select name="merk" class="form-select">
                        <option value="">-- Semua Merk --</option>
                        <?php foreach ($daftar_merk as $m): ?>
                            <option value="<?= esc($m['merk']); ?>" <?= ($merk_terpilih == $m['merk']) ? 'selected' : ''; ?>>
                                <?= esc($m['merk']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    <a href="<?= base_url('laporan'); ?>" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA 3 TABEL -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>No Faktur</th>
                            <th>Tgl Jual</th>
                            <th>Konsumen / Pembeli</th>
                            <th>Kendaraan / Motor</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Total Bayar</th>
                            <th>Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($laporan)): ?>
                            <tr>
                                <td colspan="9" class="text-center py-3">Tidak ada data transaksi ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($laporan as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark"><?= esc($row['no_faktur']); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?= date('d/m/Y', strtotime($row['tanggal_penjualan'])); ?>
                                    </td>
                                    <!-- Data dari Tabel pelanggan -->
                                    <td>
                                        <b><?= esc($row['nama_pelanggan']); ?></b><br>
                                        <small class="text-muted"><?= esc($row['no_hp']); ?> | <?= esc($row['alamat']); ?></small>
                                    </td>
                                    <!-- Data dari Tabel motor -->
                                    <td>
                                        <b><?= esc($row['nama_motor']); ?></b><br>
                                        <span class="badge bg-info text-dark"><?= esc($row['merk']); ?></span>
                                        <span class="badge bg-secondary"><?= esc($row['tipe']); ?></span>
                                    </td>
                                    <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td class="text-center fw-bold"><?= esc($row['jumlah_beli']); ?> unit</td>
                                    <td class="text-end fw-bold text-primary">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                    <td class="text-center"><?= esc($row['metode_pembayaran']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>