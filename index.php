<?php
require 'layout/header.php';
require_once 'app/modelMobilController.php';


$modelMobilController = new modelMobilController();
$modelsmbl = $modelMobilController->getModelMbls();

?>
<div class="container mt-5">
        <h1>Berkah Onderdil</h1>
        <div class="card">
            <div class="card-header">
                <h5>Table Model Mobil</h5>
            </div>
            <div class="card-body">  
                <a href="add_modelMobil.php" class="btn btn-primary">+ Tambah</a>
                <a href="viewSparepart.php" class="btn btn-primary">Lihat Sparepart</a>
                <table id="modelMobil" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach($modelsmbl as $modelmbl) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $modelmbl['brand']; ?></td>
                            <td><?= $modelmbl['model']; ?></td>
                            <td><?= $modelmbl['tahun']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>   
            </div>
        </div>
    </div>
 <?php 
require 'layout/footer.php';  ?>