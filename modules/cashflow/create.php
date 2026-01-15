<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';
require_once '../../config/constants.php';

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $tipe = sanitize($_POST['tipe']);
    $kategori = sanitize($_POST['kategori']);
    $jumlah = floatval($_POST['jumlah']);
    $keterangan = sanitize($_POST['keterangan']);
    
    $saldo_awal = getSaldoTerakhir($db);
    
    if ($tipe == 'PEMASUKAN') {
        $saldo_akhir = $saldo_awal + $jumlah;
    } else {
        $saldo_akhir = $saldo_awal - $jumlah;
    }
    
    $stmt = $db->prepare("INSERT INTO cashflow (tanggal, tipe, kategori, jumlah, keterangan, saldo_awal, saldo_akhir) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdsdd", $tanggal, $tipe, $kategori, $jumlah, $keterangan, $saldo_awal, $saldo_akhir);
    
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
    <title>Tambah Transaksi - Joki Management</title>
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
    <script>
        function updateKategoriOptions() {
            const tipe = document.getElementById('tipe').value;
            const kategori = document.getElementById('kategori');
            
            kategori.innerHTML = '';
            
            let options = [];
            if (tipe === 'PEMASUKAN') {
                options = ['PELUNASAN', 'DP', 'HUTANG'];
            } else if (tipe === 'PENGELUARAN') {
                options = ['PIUTANG', 'OPRASIONAL', 'KONSUMSI', 'GAJI', 'PAJAK'];
            }
            
            options.forEach(opt => {
                const option = document.createElement('option');
                option.value = opt;
                option.textContent = opt;
                kategori.appendChild(option);
            });
        }
        
        window.onload = function() {
            updateKategoriOptions();
        };
    </script>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tambah Transaksi Cashflow</h1>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Form Transaksi</h2>
            
            <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipe Transaksi</label>
                        <select name="tipe" id="tipe" onchange="updateKategoriOptions()" required>
                            <option value="PEMASUKAN">PEMASUKAN</option>
                            <option value="PENGELUARAN">PENGELUARAN</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" id="kategori" required>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" step="0.01" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan"></textarea>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success">Simpan Transaksi</button>
                    <a href="index.php" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>