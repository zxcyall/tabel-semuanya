<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';
require_once '../../config/constants.php';

$db = new Database();

// Get sales list
$sales_list = $db->query("SELECT * FROM referrals ORDER BY nama_sales");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_transaksi = sanitize($_POST['kode_transaksi']);
    $nama_customer = sanitize($_POST['nama_customer']);
    $deadline = sanitize($_POST['deadline']);
    $status = sanitize($_POST['status']);
    $dp_amount = floatval($_POST['dp_amount']);
    $pajak = floatval($_POST['pajak']);
    $total_price = floatval($_POST['total_price']);
    $fee = floatval($_POST['fee']);
    $worker = sanitize($_POST['worker']);
    $sales_id = !empty($_POST['sales_id']) ? intval($_POST['sales_id']) : NULL;
    $referral_type = !empty($_POST['referral_type']) ? sanitize($_POST['referral_type']) : NULL;
    
    $margin = calculateMargin($total_price, $fee, $pajak);
    
    $code_referral = '';
    if ($sales_id && $referral_type) {
        $sales_data = $db->query("SELECT * FROM referrals WHERE id = $sales_id")->fetch_assoc();
        $code_referral = $referral_type == 'LIVE' ? $sales_data['code_live'] : $sales_data['code_general'];
        
        // Update komisi jika status LUNAS atau DP
        if ($status == 'LUNAS' || $status == 'DP') {
            $komisi = getKomisiAmount($referral_type);
            $db->query("UPDATE referrals SET total_komisi = total_komisi + $komisi WHERE id = $sales_id");
        }
    }
    
    $stmt = $db->prepare("INSERT INTO projects (kode_transaksi, nama_customer, deadline, status, dp_amount, pajak, total_price, fee, margin, worker, code_referral, referral_type, sales_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdddddsssi", $kode_transaksi, $nama_customer, $deadline, $status, $dp_amount, $pajak, $total_price, $fee, $margin, $worker, $code_referral, $referral_type, $sales_id);
    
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
    <title>Tambah Project - Joki Management</title>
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
            <h1>Tambah Project Baru</h1>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Form Project</h2>
            
            <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="form-group">
                        <label>Kode Transaksi (4 Digit)</label>
                        <input type="text" name="kode_transaksi" maxlength="4" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Customer</label>
                        <input type="text" name="nama_customer" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Deadline</label>
                        <input type="date" name="deadline" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="LUNAS">LUNAS</option>
                            <option value="DP">DP</option>
                            <option value="MISSING">MISSING</option>
                            <option value="REVISI">REVISI</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Jumlah DP (jika status DP)</label>
                        <input type="number" name="dp_amount" step="0.01" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label>Total Price</label>
                        <input type="number" name="total_price" step="0.01" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Fee Worker</label>
                        <input type="number" name="fee" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Pajak</label>
                        <input type="number" name="pajak" step="0.01" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Worker</label>
                    <input type="text" name="worker" required>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Sales</label>
                        <select name="sales_id">
                            <option value="">Tanpa Sales</option>
                            <?php while ($sales = $sales_list->fetch_assoc()): ?>
                            <option value="<?= $sales['id'] ?>"><?= $sales['nama_sales'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipe Referral</label>
                        <select name="referral_type">
                            <option value="">-</option>
                            <option value="LIVE">LIVE (Rp 5.000)</option>
                            <option value="GENERAL">GENERAL (Rp 15.000)</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success">Simpan Project</button>
                    <a href="index.php" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>