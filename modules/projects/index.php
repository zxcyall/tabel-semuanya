<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

// Filter
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT p.*, r.nama_sales FROM projects p LEFT JOIN referrals r ON p.sales_id = r.id WHERE 1=1";
if ($filter_status) {
    $sql .= " AND p.status = '" . $db->escape($filter_status) . "'";
}
if ($search) {
    $sql .= " AND (p.kode_transaksi LIKE '%" . $db->escape($search) . "%' OR p.nama_customer LIKE '%" . $db->escape($search) . "%')";
}
$sql .= " ORDER BY p.created_at DESC";

$projects = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; margin-bottom: 30px; }
        .header h1 { margin-bottom: 10px; }
        .nav { display: flex; gap: 15px; margin-top: 15px; }
        .nav a { color: white; text-decoration: none; padding: 8px 15px; background: #34495e; border-radius: 5px; }
        .nav a:hover { background: #1abc9c; }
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
        input, select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; font-size: 14px; }
        table th { background: #34495e; color: white; }
        table tr:hover { background: #f8f9fa; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #27ae60; color: white; }
        .badge-warning { background: #f39c12; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
        .badge-info { background: #3498db; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Projects Management</h1>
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
            <h2>Daftar Projects</h2>
            
            <div class="toolbar">
                <div class="filters">
                    <form method="GET" style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Cari kode/customer..." value="<?= htmlspecialchars($search) ?>">
                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="LUNAS" <?= $filter_status == 'LUNAS' ? 'selected' : '' ?>>LUNAS</option>
                            <option value="DP" <?= $filter_status == 'DP' ? 'selected' : '' ?>>DP</option>
                            <option value="MISSING" <?= $filter_status == 'MISSING' ? 'selected' : '' ?>>MISSING</option>
                            <option value="REVISI" <?= $filter_status == 'REVISI' ? 'selected' : '' ?>>REVISI</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
                <div>
                    <a href="create.php" class="btn btn-success">+ Tambah Project</a>
                    <a href="../../exports/handler.php?type=projects" class="btn btn-warning">Export CSV</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>DP</th>
                        <th>Total Price</th>
                        <th>Fee</th>
                        <th>Pajak</th>
                        <th>Margin</th>
                        <th>Worker</th>
                        <th>Sales</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $projects->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['kode_transaksi'] ?></td>
                        <td><?= $row['nama_customer'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['deadline'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $row['status'] == 'LUNAS' ? 'success' : ($row['status'] == 'DP' ? 'warning' : ($row['status'] == 'REVISI' ? 'info' : 'danger')) ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td><?= formatRupiah($row['dp_amount']) ?></td>
                        <td><?= formatRupiah($row['total_price']) ?></td>
                        <td><?= formatRupiah($row['fee']) ?></td>
                        <td><?= formatRupiah($row['pajak']) ?></td>
                        <td><?= formatRupiah($row['margin']) ?></td>
                        <td><?= $row['worker'] ?></td>
                        <td><?= $row['nama_sales'] ? $row['nama_sales'] . ' (' . $row['referral_type'] . ')' : '-' ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus project ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>