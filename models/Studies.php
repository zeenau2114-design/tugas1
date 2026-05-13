<?php
class Studies {
    private $koneksi;

    public function __construct() {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function index() {
        $sql = "SELECT s.*, l.nama AS nama_level
                FROM studies s
                JOIN level l ON l.id = s.idlevel
                ORDER BY s.tahun_lulus ASC, s.id ASC";
        return $this->koneksi->query($sql);
    }

    public function getById($id) {
        $ps = $this->koneksi->prepare(
            "SELECT s.*, l.nama AS nama_level
             FROM studies s
             JOIN level l ON l.id = s.idlevel
             WHERE s.id = ?"
        );
        $ps->execute([$id]);
        return $ps->fetch();
    }

    public function simpan($data) {
        // $data = [nama, idlevel, keterangan, tahun_lulus, foto_sekolah]
        $ps = $this->koneksi->prepare(
            "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $ps->execute($data);
    }

    public function update($data) {
        // $data = [nama, idlevel, keterangan, tahun_lulus, foto_sekolah, id]
        $ps = $this->koneksi->prepare(
            "UPDATE studies SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=?
             WHERE id=?"
        );
        return $ps->execute($data);
    }

    public function hapus($id) {
        $ps = $this->koneksi->prepare("DELETE FROM studies WHERE id = ?");
        return $ps->execute([$id]);
    }

    public function getFotoById($id) {
        $ps = $this->koneksi->prepare("SELECT foto_sekolah FROM studies WHERE id = ?");
        $ps->execute([$id]);
        $row = $ps->fetch();
        return $row ? $row['foto_sekolah'] : null;
    }
}
?>
