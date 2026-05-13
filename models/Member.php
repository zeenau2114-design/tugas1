<?php
class Member {
    private $koneksi;

    public function __construct() {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function cekLogin($data) {
        // Pola SHA1(MD5()) sama persis dengan referensi
        $sql = "SELECT * FROM member WHERE username = ? AND password = SHA1(MD5(?))";
        $ps  = $this->koneksi->prepare($sql);
        $ps->execute($data);
        return $ps->fetch();
    }
}
?>
