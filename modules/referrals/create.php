<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_sales = sanitize($_POST['nama_sales']);
    $code_live = sanitize($_POST['code_live']);
    $code_general = sanitize($_POST['code_general']);
    
    // Check if codes already exist
    $check = $db->query("SELECT * FROM referrals WHERE code_live='$code_live' OR code_general='$code_general'");
    if ($check->num_rows > 0) {
        $error = "Kode referral sudah digunakan!";
    } else {
        $stmt = $db->prepare("INSERT INTO referrals (nama_sales, code_live, code_general) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama_sales, $code_live, $code_general);
        
        if ($stmt->execute()) {
            redirect('index.php');
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sales - Joki Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 20px; color: #2c3e50; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-success { background: #27ae60; color: white; }
        .btn-secondary { background: #95a5a6; color: white; margin-left: 10px; text-decoration: none; display: inline-block; padding: 12px 30px; }
        .btn:hover { opacity: 0.9; }
        .error { background: #e74c3c; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .info { background: #3498db; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tambah Sales Baru</h1>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Form Sales</h2>
            
            <div class="info">
                <strong>Info:</strong> Setiap sales memiliki 2 kode referral:
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li><strong>LIVE:</strong> Untuk customer yang didapat saat live (Komisi Rp 5.000)</li>
                    <li><strong>GENERAL:</strong> Untuk customer dari share link umum (Komisi Rp 15.000)</li>
                </ul>
            </div>

            <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Sales</label>
                    <input type="text" name="nama_sales" required>
                </div>
                
                <div class="form-group">
                    <label>Kode LIVE (contoh: LIVE001)</label>
                    <input type="text" name="code_live" placeholder="LIVE001" required>
                </div>
                
                <div class="form-group">
                    <label>Kode GENERAL (contoh: GEN001)</label>
                    <input type="text" name="code_general" placeholder="GEN001" required>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success">Simpan Sales</button>
                    <a href="index.php" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>