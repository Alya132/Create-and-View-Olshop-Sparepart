<?php
require 'layout/header.php';
require_once 'app/sparepartController.php';
require_once 'app/modelMobilController.php';
require_once 'classes/form.php';

$sparepartController = new sparepartController();
$form = new form("","addSparepart","Submit");

$modelMobilController = new modelMobilController();
$mobilList = $modelMobilController->getModelMbls();

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $sparepartController->addSparepart($_POST);
}


?>
<div class="container mt-5">
        <h1>Berkah Onderdil</h1>
        <div class="card">
            <div class="card-header">
                <h5>Tambah Sparepart</h5>
            </div>
            <div class="card-body">  
                <?php
                $optionsMobil = array("" => "-- Pilih Model Mobil --");
foreach($mobilList as $mobil){
    $optionsMobil[$mobil['id_mobil']] = $mobil['brand']." - ".$mobil['model']." (".$mobil['tahun'].")";
}
$form->addField(
    "id_mobil", 
    "Model Mobil", 
    "select", 
    $optionsMobil, 
    "class='form-control' required"
);

// Text input Nama Sparepart
$form->addField(
    "nama", 
    "Nama Sparepart", 
    "text", 
    array(), 
    "class='form-control' required"
);

// Number input Stock
$form->addField(
    "stock", 
    "Stock", 
    "number", 
    array(), 
    "class='form-control' required min='0'"
);

// Radio Grade
$form->addField(
    "grade", 
    "Grade", 
    "radio", 
    array("A"=>"A", "B"=>"B", "C"=>"C"), 
    "required"
);

// Number input Harga
$form->addField(
    "harga", 
    "Harga", 
    "number", 
    array(), 
    "class='form-control' required min='0'"
);

// Textarea Deskripsi
$form->addField(
    "deskripsi", 
    "Deskripsi", 
    "textarea", 
    array(), 
    "class='form-control' rows='4' cols='40'"
);

// Tampilkan form
$form->displayForm();
?>
                <div class="float-beggin">
                     <a href="viewSparepart.php" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </div>
 <?php 
require 'layout/footer.php';  ?>