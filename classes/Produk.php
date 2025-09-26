<?php

class Mobil 
{
    //properties
    private $model_mobil;
    private $brand_mobil;
    private $tahun;

    public function __construct($model_mobil,$brand_mobil,$tahun)
    {
        $this->model_mobil=$model_mobil;
        $this->brand_mobil=$brand_mobil;
        $this->tahun=$tahun;
    }
    //getter
    public function getModelMobil(){
        return $this->model_mobil;
    }
    public function getBrandMobil(){
        return $this->brand_mobil;
    }
    public function getTahunMobil(){
        return $this->tahun;
    }
    //setter
    public function setModelMobil($model_mobil){
        $this->model_mobil=$model_mobil;
    }
    public function setBrandMobil($brand_mobil){
        $this->brand_mobil=$brand_mobil;
    }
    public function setTahunMobil($tahun){
        $this->tahun=$tahun;
    }
}

class Sparepart
{
    private $id_mobil;
    private $nama;
    private $stock;
    private $grade;
    private $harga;
    private $deskripsi;

    public function __construct($id_mobil,$nama,$stock,$harga)
    {
        $this->id_mobil=$id_mobil;
        $this->nama=$nama;
        $this->stock=$stock;
        $this->harga=$harga;
    }
        //getter
    public function getIdMobil(){
        return $this->id_mobil;
    }
    public function getNamaPart(){
        return $this->nama;
    }
    public function getStock(){
        return $this->stock;
    }
     public function getGrade(){
        return $this->grade;
    }
    public function getHarga(){
        return $this->harga;
    }
    public function getDes(){
        return $this->deskripsi;
    }
    //setter
    public function setIdMobil($id_mobil){
        $this->id_mobil=$id_mobil;
    }
    public function setNamaPart($nama){
        $this->nama=$nama;
    }
    public function setStock($stock){
        $this->stock=$stock;
    }
    public function setGrade($grade){
        $this->grade=$grade;
    }
    public function setHarga($harga){
        $this->harga=$harga;
    }
    public function setDes($deskripsi){
        $this->deskripsi=$deskripsi;
    }
}