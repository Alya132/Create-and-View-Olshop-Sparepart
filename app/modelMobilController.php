<?php

require_once 'Database.php';

class modelMobilController{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getModelMbls(){
        $result = mysqli_query($this->db,"SELECT * FROM model");
        $modelsmbl = [];

        while ($modelmbl = mysqli_fetch_assoc($result)){
            $modelsmbl[] = $modelmbl;
        }
        return $modelsmbl;
    }
    public function addModelMobil($data){
        $brand = $this->filter($data['brand']);
        $model = $this->filter($data['model']);
        $tahun = $this->filter($data['tahun']);

        $sql=$this->db->prepare("INSERT INTO model (brand,model,tahun) VALUES (?, ?, ?)");
        $sql->bind_param("ssi", $brand, $model, $tahun);

        if($sql->execute()){
            echo "<script>
            alert('Berhasil menambahkan model mobil!')
            window.location.href = 'index.php';
            </script>";
        }else {
            echo "<script>
            alert('Gagal menambahkan model mobil! Error : ".$sql->error."')
            window.location.href = 'add_ModelMobil.php';
            </script>";
        }
    }
    private function filter($input){
        return htmlspecialchars(strip_tags($input));
    }
}