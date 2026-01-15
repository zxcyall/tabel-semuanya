<?php
require_once '../core/Database.php';
require_once '../core/Functions.php';

$db = new Database();
$type = isset($_GET['type']) ? $_GET['type'] : '';

if (!$type) {
    die('Export type not specified');
}

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $type . '_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

switch ($type) {
    case 'projects':
        // Headers
        fputcsv($output, ['Kode Transaksi', 'Customer', 'Deadline', 'Status', 'DP', 'Total Price', 'Fee', 'Pajak', 'Margin', 'Worker', 'Sales', 'Referral Type', 'Created At']);
        
        // Data
        $result = $db->query("SELECT p.*, r.nama_sales FROM projects p LEFT JOIN referrals r ON p.sales_id = r.id ORDER BY p.created_at DESC");
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['kode_transaksi'],
                $row['nama_customer'],
                $row['deadline'],
                $row['status'],
                $row['dp_amount'],
                $row['total_price'],
                $row['fee'],
                $row['pajak'],
                $row['margin'],
                $row['worker'],
                $row['nama_sales'] ?? '-',
                $row['referral_type'] ?? '-',
                $row['created_at']
            ]);
        }
        break;
        
    case 'cashflow':
        // Headers
        fputcsv($output, ['Tanggal', 'Tipe', 'Kategori', 'Jumlah', 'Saldo Awal', 'Saldo Akhir', 'Keterangan', 'Created At']);
        
        // Data
        $result = $db->query("SELECT * FROM cashflow ORDER BY tanggal DESC");
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['tanggal'],
                $row['tipe'],
                $row['kategori'],
                $row['jumlah'],
                $row['saldo_awal'],
                $row['saldo_akhir'],
                $row['keterangan'],
                $row['created_at']
            ]);
        }
        break;
        
    case 'referrals':
        // Headers
        fputcsv($output, ['Nama Sales', 'Code LIVE', 'Code GENERAL', 'Total Komisi', 'Created At']);
        
        // Data
        $result = $db->query("SELECT * FROM referrals ORDER BY nama_sales");
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [
                $row['nama_sales'],
                $row['code_live'],
                $row['code_general'],
                $row['total_komisi'],
                $row['created_at']
            ]);
        }
        break;
        
    default:
        die('Invalid export type');
}

fclose($output);
exit();
?>