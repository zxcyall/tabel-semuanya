<?php
require_once '../../core/Database.php';
require_once '../../core/Functions.php';

$db = new Database();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $db->query("DELETE FROM referrals WHERE id = $id");
}

redirect('index.php');
?>