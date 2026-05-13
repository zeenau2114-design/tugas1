<?php
session_start();
if (!isset($_SESSION['MEMBER'])) {
    header('Location: ../index.php?hal=login');
    exit;
}

include_once '../koneksi.php';
include_once '../models/Studies.php';

$obj = new Studies();
$act = $_POST['proses'] ?? $_GET['act'] ?? '';

// ---- Helper upload foto ----
function uploadFoto($fieldName, $uploadDir) {
    if (empty($_FILES[$fieldName]['name'])) return null;
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext     = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;
    if ($_FILES[$fieldName]['size'] > 2 * 1024 * 1024) return null;
    $namaFile = uniqid('school_') . '.' . $ext;
    move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadDir . $namaFile);
    return $namaFile;
}

$uploadDir = '../uploads/foto_sekolah/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($act === 'simpan') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = intval($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = !empty($_POST['tahun_lulus']) ? intval($_POST['tahun_lulus']) : null;
    $foto        = uploadFoto('foto_sekolah', $uploadDir);

    $obj->simpan([$nama, $idlevel, $keterangan, $tahun_lulus, $foto]);
    header('Location: ../index.php?hal=studies_list');
    exit;
}

if ($act === 'update') {
    $id          = intval($_POST['id']);
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = intval($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = !empty($_POST['tahun_lulus']) ? intval($_POST['tahun_lulus']) : null;

    // Ambil foto lama
    $fotoLama = $obj->getFotoById($id);
    $foto     = uploadFoto('foto_sekolah', $uploadDir);

    if ($foto) {
        // Hapus foto lama jika ada
        if ($fotoLama && file_exists($uploadDir . $fotoLama)) {
            unlink($uploadDir . $fotoLama);
        }
    } else {
        $foto = $fotoLama; // Pakai foto lama
    }

    $obj->update([$nama, $idlevel, $keterangan, $tahun_lulus, $foto, $id]);
    header('Location: ../index.php?hal=studies_list');
    exit;
}

if ($act === 'hapus') {
    $id       = intval($_GET['id']);
    $fotoLama = $obj->getFotoById($id);
    if ($fotoLama && file_exists($uploadDir . $fotoLama)) {
        unlink($uploadDir . $fotoLama);
    }
    $obj->hapus($id);
    header('Location: ../index.php?hal=studies_list');
    exit;
}

header('Location: ../index.php?hal=studies_list');
exit;
?>
