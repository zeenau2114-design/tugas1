<?php
$dsn      = 'mysql:dbname=db_portofolio;host=localhost;port=3306';
$user     = 'root';
$password = '';

try {
    $dbh = new PDO($dsn, $user, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('<div class="alert alert-danger m-3">Koneksi database gagal: ' . $e->getMessage() . '</div>');
}
?>
