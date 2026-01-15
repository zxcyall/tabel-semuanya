<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$cashflow = $db->query("SELECT * FROM cashflow WHERE id = $id")->fetch_assoc();

if (!$cashflow) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $tipe = sanitize($_POST['tipe']);
    $kategori = sanitize($_POST['kategori']);
    $jumlah = floatval($_POST['jumlah']);
    $keterangan = sanitize($_POST['keterangan']);
    
    // Recalculate saldo
    $prev_cashflow = $db->query("SELECT saldo_akhir FROM cashflow WHERE id < $id ORDER BY id DESC LIMIT 1")->fetch_assoc();
    $saldo_awal = $prev_cashflow ? $prev_cashflow['saldo_akhir'] : 0;
    
    if ($tipe == 'PEMASUKAN') {
        $saldo_akhir = $saldo_awal + $jumlah;
    } else {
        $saldo_akhir = $saldo_awal - $jumlah;
    }
    
    $stmt = $db->prepare("UPDATE cashflow SET tanggal=?, tipe=?, kategori=?, jumlah=?, keterangan=?, saldo_awal=?, saldo_akhir=? WHERE id=?");
    $stmt->bind_param("sssdsdd i", $tanggal, $tipe, $kategori, $jumlah, $keterangan, $saldo_awal, $saldo_akhir, $id);
    
    if ($stmt->execute()) {
        redirect('index.php');
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        textarea { resize: vertical; min-height: 100px; }
        .btn { padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-success { background: #27ae60; color: white; }
        .btn-secondary { background: #95a5a6; color: white; margin-left: 10px; text-decoration: none; display: inline-block; padding: 12px 30px; }
        .btn:hover { opacity: 0.9; }
        .error { background: #e74c3c; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Edit Transaksi</h1>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Form Edit Transaksi</h2>
            
            <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="<?= $cashflow['tanggal'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipe Transaksi</label>
                        <select name="tipe" required>
                            <option value="PEMASUKAN" <?= $cashflow['tipe'] == 'PEMASUKAN' ? 'selected' : '' ?>>PEMASUKAN</option>
                            <option value="PENGELUARAN" <?= $cashflow['tipe'] == 'PENGELUARAN' ? 'selected' : '' ?>>PENGELUARAN</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <option value="PELUNASAN" <?= $cashflow['kategori'] == 'PELUNASAN' ? 'selected' : '' ?>>PELUNASAN</option>
                            <option value="DP" <?= $cashflow['kategori'] == 'DP' ? 'selected' : '' ?>>DP</option>
                            <option value="HUTANG" <?= $cashflow['kategori'] == 'HUTANG' ? 'selected' : '' ?>>HUTANG</option>
                            <option value="PIUTANG" <?= $cashflow['kategori'] == 'PIUTANG' ? 'selected' : '' ?>>PIUTANG</option>
                            <option value="OPRASIONAL" <?= $cashflow['kategori'] == 'OPRASIONAL' ? 'selected' : '' ?>>OPRASIONAL</option>
                            <option value="KONSUMSI" <?= $cashflow['kategori'] == 'KONSUMSI' ? 'selected' : '' ?>>KONSUMSI</option>
                            <option value="GAJI" <?= $cashflow['kategori'] == 'GAJI' ? 'selected' : '' ?>>GAJI</option>
                            <option value="PAJAK" <?= $cashflow['kategori'] == 'PAJAK' ? 'selected' : '' ?>>PAJAK</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" step="0.01" value="<?= $cashflow['jumlah'] ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"><?= $cashflow['keterangan'] ?></textarea>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success">Update Transaksi</button>
                    <a href="index.php" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>