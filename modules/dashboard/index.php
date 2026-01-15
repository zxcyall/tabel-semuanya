<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

// Get statistics
$total_projects = $db->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
$total_pemasukan = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PEMASUKAN'")->fetch_assoc()['total'] ?? 0;
$total_pengeluaran = $db->query("SELECT SUM(jumlah) as total FROM cashflow WHERE tipe='PENGELUARAN'")->fetch_assoc()['total'] ?? 0;
$saldo = $total_pemasukan - $total_pengeluaran;

$recent_projects = $db->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Joki Management</title>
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
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        table th { background: #34495e; color: white; }
        table tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Joki Management System</h1>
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
            <div class="stat-card">
                <h3>Total Projects</h3>
                <div class="value"><?= $total_projects ?></div>
            </div>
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
            <h2>Recent Projects</h2>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Total Price</th>
                        <th>Margin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $recent_projects->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['kode_transaksi'] ?></td>
                        <td><?= $row['nama_customer'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['deadline'])) ?></td>
                        <td><?= $row['status'] ?></td>
                        <td><?= formatRupiah($row['total_price']) ?></td>
                        <td><?= formatRupiah($row['margin']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>