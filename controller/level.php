<?php
session_start();
if (!isset($_SESSION['MEMBER'])) {
    header('Location: ../index.php?hal=login');
    exit;
}

include_once '../koneksi.php';
include_once '../models/Level.php';

$obj = new Level();
$act = $_POST['proses'] ?? $_GET['act'] ?? '';

if ($act === 'simpan') {
    $nama = trim($_POST['nama'] ?? '');
    if (!empty($nama)) {
        $obj->simpan([$nama]);
    }
    header('Location: ../index.php?hal=level_list');
    exit;
}

if ($act === 'update') {
    $id   = intval($_POST['id']);
    $nama = trim($_POST['nama'] ?? '');
    if (!empty($nama)) {
        $obj->update([$nama, $id]);
    }
    header('Location: ../index.php?hal=level_list');
    exit;
}

if ($act === 'hapus') {
    $id = intval($_GET['id']);
    $obj->hapus($id);
    header('Location: ../index.php?hal=level_list');
    exit;
}

header('Location: ../index.php?hal=level_list');
exit;
?>
