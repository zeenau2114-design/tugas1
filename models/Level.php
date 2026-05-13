<?php
class Level {
    private $koneksi;

    public function __construct() {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function index() {
        $sql = "SELECT * FROM level ORDER BY id ASC";
        return $this->koneksi->query($sql);
    }

    public function getById($id) {
        $ps = $this->koneksi->prepare("SELECT * FROM level WHERE id = ?");
        $ps->execute([$id]);
        return $ps->fetch();
    }

    public function simpan($data) {
        $ps = $this->koneksi->prepare("INSERT INTO level (nama) VALUES (?)");
        return $ps->execute($data);
    }

    public function update($data) {
        // $data = [nama, id]
        $ps = $this->koneksi->prepare("UPDATE level SET nama = ? WHERE id = ?");
        return $ps->execute($data);
    }

    public function hapus($id) {
        $ps = $this->koneksi->prepare("DELETE FROM level WHERE id = ?");
        return $ps->execute([$id]);
    }
}
?>
