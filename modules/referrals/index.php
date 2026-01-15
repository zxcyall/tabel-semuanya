<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

$referrals = $db->query("SELECT * FROM referrals ORDER BY nama_sales");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referrals - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; margin-bottom: 30px; }
        .header h1 { margin-bottom: 10px; }
        .nav { display: flex; gap: 15px; margin-top: 15px; }
        .nav a { color: white; text-decoration: none; padding: 8px 15px; background: #34495e; border-radius: 5px; }
        .nav a:hover { background: #1abc9c; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn:hover { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        table th { background: #34495e; color: white; }
        table tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Referrals Management</h1>
            <div class="nav">
                <a href="../dashboard/index.php">Dashboard</a>
                <a href="../projects/index.php">Projects</a>
                <a href="../cashflow/index.php">Cashflow</a>
                <a href="../referrals/index.php">Referrals</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Daftar Sales & Komisi</h2>
            
            <div class="toolbar">
                <div></div>
                <div>
                    <a href="create.php" class="btn btn-success">+ Tambah Sales</a>
                    <a href="../../exports/handler.php?type=referrals" class="btn btn-warning">Export CSV</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Sales</th>
                        <th>Code LIVE</th>
                        <th>Code GENERAL</th>
                        <th>Total Komisi</th>
                        <th>Tanggal Dibuat</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $referrals->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['nama_sales'] ?></td>
                        <td><code><?= $row['code_live'] ?></code></td>
                        <td><code><?= $row['code_general'] ?></code></td>
                        <td><strong><?= formatRupiah($row['total_komisi']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus sales ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div style="margin-top: 30px; padding: 20px; background: #ecf0f1; border-radius: 5px;">
                <h3 style="margin-bottom: 15px;">Informasi Komisi:</h3>
                <p>• <strong>LIVE:</strong> Rp 5.000 per project (untuk customer yang didapat saat live)</p>
                <p>• <strong>GENERAL:</strong> Rp 15.000 per project (untuk customer yang didapat dari share link umum)</p>
                <p style="margin-top: 10px; font-style: italic; color: #7f8c8d;">Komisi dihitung valid jika customer sudah bayar LUNAS atau minimal DP</p>
            </div>
        </div>
    </div>
</body>
</html>