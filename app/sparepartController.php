<?php

require_once 'Database.php';

class sparepartController{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getSpareparts(){

        $result = mysqli_query($this->db,
        "SELECT s.id_sparepart, 
           m.brand, m.model, m.tahun,
           s.nama, s.stock, s.grade, s.harga, s.deskripsi
    FROM sparepart s
    JOIN model m ON s.id_mobil = m.id_mobil
    ORDER BY s.id_sparepart DESC");
        $spareparts = [];

        while ($sparepart = mysqli_fetch_assoc($result)){
            $spareparts[] = $sparepart;
        }
        return $spareparts;
    }
    public function addSparepart($data){
        $id_mobil = $this->filter($data['id_mobil']);
        $nama = $this->filter($data['nama']);
        $stock = $this->filter($data['stock']);
        $grade = $this->filter($data['grade']);
        $harga = $this->filter($data['harga']);
        $deskripsi = $this->filter($data['deskripsi']);

        $sql=$this->db->prepare("INSERT INTO sparepart (id_mobil,nama,stock,grade,harga,deskripsi) VALUES (?, ?, ?, ?, ?, ?)");
        $sql->bind_param("isisis", $id_mobil, $nama, $stock, $grade, $harga, $deskripsi);

        if($sql->execute()){
            echo "<script>
            alert('Berhasil menambahkan model mobil!')
            window.location.href = 'viewSparepart.php';
            </script>";
        }else {
            echo "<script>
            alert('Gagal menambahkan model mobil! Error : ".$sql->error."')
            window.location.href = 'add_sparepart.php';
            </script>";
        }
    }
    private function filter($input){
        return htmlspecialchars(strip_tags($input));
    }
}