<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

// Get monthly summary
$monthly = $db->query("
    SELECT 
        DATE_FORMAT(tanggal, '%Y-%m') as bulan,
        SUM(CASE WHEN tipe='PEMASUKAN' THEN jumlah ELSE 0 END) as pemasukan,
        SUM(CASE WHEN tipe='PENGELUARAN' THEN jumlah ELSE 0 END) as pengeluaran
    FROM cashflow 
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan DESC
");

// Get category breakdown
$kategori_pemasukan = $db->query("
    SELECT kategori, SUM(jumlah) as total 
    FROM cashflow 
    WHERE tipe='PEMASUKAN' 
    GROUP BY kategori
");

$kategori_pengeluaran = $db->query("
    SELECT kategori, SUM(jumlah) as total 
    FROM cashflow 
    WHERE tipe='PENGELUARAN' 
    GROUP BY kategori
");

$total_pemasukan = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PEMASUKAN'")->fetch_assoc()['total'] ?? 0;
$total_pengeluaran = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PENGELUARAN'")->fetch_assoc()['total'] ?? 0;
$saldo = $total_pemasukan - $total_pengeluaran;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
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
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        table th { background: #34495e; color: white; }
        table tr:hover { background: #f8f9fa; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #3498db; color: white; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Laporan Keuangan</h1>
            <div class="nav">
                <a href="../dashboard/index.php">Dashboard</a>
                <a href="../projects/index.php">Projects</a>
                <a href="../cashflow/index.php">Cashflow</a>
                <a href="../referrals/index.php">Referrals</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="index.php" class="btn btn-primary">← Kembali ke Cashflow</a>
        </div>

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
                <h3>Saldo Bersih</h3>
                <div class="value"><?= formatRupiah($saldo) ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Ringkasan Bulanan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $monthly->fetch_assoc()): 
                        $selisih = $row['pemasukan'] - $row['pengeluaran'];
                    ?>
                    <tr>
                        <td><?= date('F Y', strtotime($row['bulan'] . '-01')) ?></td>
                        <td><?= formatRupiah($row['pemasukan']) ?></td>
                        <td><?= formatRupiah($row['pengeluaran']) ?></td>
                        <td style="color: <?= $selisih >= 0 ? '#27ae60' : '#e74c3c' ?>; font-weight: bold;">
                            <?= formatRupiah($selisih) ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="grid-2">
            <div class="card">
                <h2>Breakdown Pemasukan</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $kategori_pemasukan->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['kategori'] ?></td>
                            <td><?= formatRupiah($row['total']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h2>Breakdown Pengeluaran</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $kategori_pengeluaran->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['kategori'] ?></td>
                            <td><?= formatRupiah($row['total']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>