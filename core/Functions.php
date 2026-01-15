<?php
function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function calculateMargin($total_price, $fee, $pajak) {
    return $total_price - $fee - $pajak;
}

function getKomisiAmount($referral_type) {
    require_once __DIR__ . '/../config/constants.php';
    return ($referral_type == 'LIVE') ? KOMISI_LIVE : KOMISI_GENERAL;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getSaldoTerakhir($db) {
    $result = $db->query("SELECT saldo_akhir FROM cashflow ORDER BY id DESC LIMIT 1");
    if ($result && $row = $result->fetch_assoc()) {
        return $row['saldo_akhir'];
    }
    return 0;
}
?>