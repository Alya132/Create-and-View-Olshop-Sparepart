<?php
require 'layout/header.php';
require_once 'app/sparepartController.php';

$sparepartController = new sparepartController();
$spareparts = $sparepartController->getSpareparts();

?>
<div class="container mt-5">
        <h1>Berkah Onderdil</h1>
        <div class="card">
            <div class="card-header">
                <h5>Table Sparepart</h5>
            </div>
            <div class="card-body">  
                <a href="add_sparepart.php" class="btn btn-primary">+ Tambah</a>
                <a href="index.php" class="btn btn-primary">Lihat Mobil</a>
                <table id="sparepart" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Model</th>
                        <th>Nama</th>
                        <th width="10%">Stock</th>
                        <th width="5%">Grade</th>
                        <th>Harga</th>
                        <th width="30%">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach($spareparts as $sparepart) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $sparepart['model']."(".$sparepart['tahun'].")"; ?></td>
                            <td><?= $sparepart['nama']; ?></td>
                            <td><?= $sparepart['stock']; ?></td>
                            <td><?= $sparepart['grade']; ?></td>
                            <td>Rp. <?= number_format($sparepart['harga'], 0,',','.'); ?></td>
                            <td><?= $sparepart['deskripsi']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>   
            </div>
        </div>
    </div>
 <?php 
require 'layout/footer.php';  ?>