<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

// Filter
$filter_tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$sql = "SELECT * FROM cashflow WHERE 1=1";
if ($filter_tipe) {
    $sql .= " AND tipe = '" . $db->escape($filter_tipe) . "'";
}
if ($filter_kategori) {
    $sql .= " AND kategori = '" . $db->escape($filter_kategori) . "'";
}
$sql .= " ORDER BY tanggal DESC, id DESC";

$cashflows = $db->query($sql);

// Summary
$total_pemasukan = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PEMASUKAN'")->fetch_assoc()['total'] ?? 0;
$total_pengeluaran = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PENGELUARAN'")->fetch_assoc()['total'] ?? 0;
$saldo = $total_pemasukan - $total_pengeluaran;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashflow - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; margin-bottom: 30px; }
        .header h1 { margin-bottom: 10px; }
        .nav { display: flex; gap: 15px; margin-top: 15px; }
        .nav a { color: white; text-decoration: none; padding: 8px 15px; background: #34495e; border-radius: 5px; }
        .nav a:hover { background: #1abc9c; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stat-card h3 { color: #7f8c8d; font-size: 14px; margin-bottom: 10px; }
        .stat-card .value { font-size: 28px; font-weight: bold; color: #2c3e50; }
        .stat-card.success .value { color: #27ae60; }
        .stat-card.danger .value { color: #e74c3c; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn:hover { opacity: 0.9; }
        .filters { display: flex; gap: 10px; }
        select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        table th { background: #34495e; color: white; }
        table tr:hover { background: #f8f9fa; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #27ae60; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Cashflow Management</h1>
            <div class="nav">
                <a href="../dashboard/index.php">Dashboard</a>
                <a href="../projects/index.php">Projects</a>
                <a href="../cashflow/index.php">Cashflow</a>
                <a href="../referrals/index.php">Referrals</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card success">
                <h3>Total Pemasukan</h3>
                <div class="value"><?= formatRupiah($total_pemasukan) ?></div>
            </div>
            <div class="stat-card danger">
                <h3>Total Pengeluaran</h3>
                <div class="value"><?= formatRupiah($total_pengeluaran) ?></div>
            </div>
            <div class="stat-card <?= $saldo >= 0 ? 'success' : 'danger' ?>">
                <h3>Saldo</h3>
                <div class="value"><?= formatRupiah($saldo) ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Daftar Transaksi</h2>
            
            <div class="toolbar">
                <div class="filters">
                    <form method="GET" style="display: flex; gap: 10px;">
                        <select name="tipe">
                            <option value="">Semua Tipe</option>
                            <option value="PEMASUKAN" <?= $filter_tipe == 'PEMASUKAN' ? 'selected' : '' ?>>PEMASUKAN</option>
                            <option value="PENGELUARAN" <?= $filter_tipe == 'PENGELUARAN' ? 'selected' : '' ?>>PENGELUARAN</option>
                        </select>
                        <select name="kategori">
                            <option value="">Semua Kategori</option>
                            <option value="PELUNASAN">PELUNASAN</option>
                            <option value="DP">DP</option>
                            <option value="HUTANG">HUTANG</option>
                            <option value="PIUTANG">PIUTANG</option>
                            <option value="OPRASIONAL">OPRASIONAL</option>
                            <option value="KONSUMSI">KONSUMSI</option>
                            <option value="GAJI">GAJI</option>
                            <option value="PAJAK">PAJAK</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
                <div>
                    <a href="create.php" class="btn btn-success">+ Tambah Transaksi</a>
                    <a href="report.php" class="btn btn-primary">Laporan</a>
                    <a href="../../exports/handler.php?type=cashflow" class="btn btn-warning">Export CSV</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Saldo Awal</th>
                        <th>Saldo Akhir</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $cashflows->fetch_assoc()): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $row['tipe'] == 'PEMASUKAN' ? 'success' : 'danger' ?>">
                                <?= $row['tipe'] ?>
                            </span>
                        </td>
                        <td><?= $row['kategori'] ?></td>
                        <td><?= formatRupiah($row['jumlah']) ?></td>
                        <td><?= formatRupiah($row['saldo_awal']) ?></td>
                        <td><?= formatRupiah($row['saldo_akhir']) ?></td>
                        <td><?= $row['keterangan'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>