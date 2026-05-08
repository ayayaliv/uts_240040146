<?php
//240040146_Dewa Ayu Dwicahya Dewanti
require_once 'database.php'; 

class Produk extends Database {
    
    public function tampilkanSemua() {
        $sql = "SELECT * FROM produk";
        return $this->conn->query($sql);
    }

    public function kurangiStok(int $id, int $jumlah) {
        if ($jumlah < 0) {
            return "Input tidak boleh negatif!";
        }

        $res = $this->conn->query("SELECT stok FROM produk WHERE id = $id");
        $data = $res->fetch_assoc();

        if ($data['stok'] < $jumlah) {
            return "Stok tidak cukup!";
        }

        $stokBaru = $data['stok'] - $jumlah;
        $this->conn->query("UPDATE produk SET stok = $stokBaru WHERE id = $id");
        return "Berhasil Terjual!";
    }

    public function cekStatusStok(int $stok) {
        if ($stok < 5) {
            return "<b style='color:red;'>[!] Stok Menipis</b>";
        }
        return "Tersedia";
    }
}
?>