<?php
require 'layout/header.php';
require_once 'app/modelMobilController.php';
require_once 'classes/form.php';

$modelMobilController = new modelMobilController();
$form = new form("","addModelMobil","Submit");

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $modelMobilController->addModelMobil($_POST);
}
?>
<div class="container mt-5">
        <h1>Berkah Onderdil</h1>
        <div class="card">
            <div class="card-header">
                <h5>Tambah Model Mobil</h5>
            </div>
            <div class="card-body">  
                <?php
$form->addField(
    "brand", 
    "Brand", 
    "text", 
    array(), 
    "class='form-control' required"
);
$form->addField(
    "model", 
    "Model Mobil", 
    "text", 
    array(), 
    "class='form-control' required"
);
// Number input Stock
$form->addField(
    "tahun", 
    "Tahun Keluaran", 
    "number", 
    array(), 
    "class='form-control' required min='0'"
);

// Tampilkan form
$form->displayForm();
?>
                <div class="float-beggin">
                     <a href="index.php" class="btn btn-secondary">Back</a>
                </div>
               
            </div>
        </div>
    </div>
 <?php 
require 'layout/footer.php';  ?>