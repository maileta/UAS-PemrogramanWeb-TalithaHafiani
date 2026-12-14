<?php
session_start();
require_once __DIR__ . '/src/Laundry.php';

$laundry = new Laundry();

if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}
$laundry->setTransaksi($_SESSION['transaksi']);

$pesan = '';
$tipePesan = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $hasil = $laundry->tambahTransaksi($_POST);
        $pesan = $hasil['pesan'];
        $tipePesan = $hasil['tipe'];
    } elseif ($aksi === 'ubah_status') {
        $hasil = $laundry->ubahStatus((int)($_POST['id'] ?? 0), $_POST['status'] ?? '');
        $pesan = $hasil['pesan'];
        $tipePesan = $hasil['tipe'];
    } elseif ($aksi === 'hapus') {
        $hasil = $laundry->hapusTransaksi((int)($_POST['id'] ?? 0));
        $pesan = $hasil['pesan'];
        $tipePesan = $hasil['tipe'];
    }

    $_SESSION['transaksi'] = $laundry->getTransaksi();
}

$daftar = $laundry->getTransaksi();
$totalPendapatan = $laundry->hitungPendapatanSelesai();
$totalTransaksi = count($daftar);
$jumlahProses = $laundry->hitungBerdasarkanStatus('Diproses');
$jumlahSelesai = $laundry->hitungBerdasarkanStatus('Selesai');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f7fb; }
        .hero { background:linear-gradient(120deg,#2457a7,#4c87d8); color:white; border-radius:18px; }
        .card { border:0; border-radius:15px; box-shadow:0 4px 18px rgba(30,60,90,.06); }
        .table thead th { background:#eef3fa; white-space:nowrap; }
        .angka { font-size:1.55rem; font-weight:700; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="hero p-4 mb-4">
        <h1 class="h3 mb-1">Sistem Manajemen Laundry</h1>
        <p class="mb-0">Kelola pesanan, hitung biaya laundry, dan pantau status pengerjaan.</p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-<?= htmlspecialchars($tipePesan) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($pesan) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Total transaksi</div><div class="angka"><?= $totalTransaksi ?></div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Sedang diproses</div><div class="angka"><?= $jumlahProses ?></div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Selesai</div><div class="angka"><?= $jumlahSelesai ?></div></div></div>
        <div class="col-md-3"><div class="card p-3"><div class="text-secondary">Pendapatan selesai</div><div class="angka fs-5">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card p-4">
                <h2 class="h5 mb-3">Tambah Pesanan</h2>
                <form method="post">
                    <input type="hidden" name="aksi" value="tambah">
                    <div class="mb-3">
                        <label class="form-label">Nama pelanggan</label>
                        <input type="text" name="nama" class="form-control" maxlength="60" required placeholder="Contoh: Siti">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="telepon" class="form-control" maxlength="15" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis layanan</label>
                        <select name="layanan" class="form-select" required>
                            <option value="">Pilih layanan</option>
                            <option value="Cuci Kering">Cuci Kering - Rp 5.000/kg</option>
                            <option value="Cuci Setrika">Cuci Setrika - Rp 7.000/kg</option>
                            <option value="Setrika">Setrika - Rp 4.000/kg</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" name="berat" class="form-control" min="1" max="100" step="0.5" required placeholder="Contoh: 3">
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Simpan Pesanan</button>
                </form>
                <div class="small text-secondary mt-3">Harga dihitung otomatis berdasarkan layanan dan berat cucian.</div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Daftar Pesanan</h2>
                    <span class="badge text-bg-primary"><?= $totalTransaksi ?> pesanan</span>
                </div>
                <?php if (empty($daftar)): ?>
                    <div class="text-center text-secondary py-5">Belum ada pesanan. Tambahkan pesanan melalui formulir.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr>
                                <th>No.</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th>
                            </tr></thead>
                            <tbody>
                            <?php $no = 1; foreach ($daftar as $item): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($item['nama']) ?></strong><br><small class="text-secondary"><?= htmlspecialchars($item['telepon']) ?></small></td>
                                    <td><?= htmlspecialchars($item['layanan']) ?></td>
                                    <td><?= htmlspecialchars((string)$item['berat']) ?> kg</td>
                                    <td>Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php $warna = $item['status'] === 'Selesai' ? 'success' : ($item['status'] === 'Diambil' ? 'secondary' : 'warning'); ?>
                                        <span class="badge text-bg-<?= $warna ?>"><?= htmlspecialchars($item['status']) ?></span>
                                    </td>
                                    <td>
                                        <form method="post" class="d-flex gap-1 mb-1">
                                            <input type="hidden" name="aksi" value="ubah_status">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <select name="status" class="form-select form-select-sm">
                                                <option <?= $item['status']==='Diproses'?'selected':'' ?>>Diproses</option>
                                                <option <?= $item['status']==='Selesai'?'selected':'' ?>>Selesai</option>
                                                <option <?= $item['status']==='Diambil'?'selected':'' ?>>Diambil</option>
                                            </select>
                                            <button class="btn btn-sm btn-outline-primary">Ubah</button>
                                        </form>
                                        <form method="post" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <button class="btn btn-sm btn-outline-danger w-100">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <p class="text-center text-secondary small mt-4">Proyek latihan PHP OOP • Data disimpan sementara menggunakan session browser.</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
