<?php
include "Mahasiswa.php";

//membuat object
$yudha = new Mahasiswa("2110010430", "Yudha Rifqi Ananta", "Laki-Laki", "yudha.rifki.ananta@gmail.com", "087816104232");
// $yudha->setNim(2110010430);
// $yudha->setNama("Yudha Rifqi Ananta");
// $yudha->setJk("Laki-Laki");
// $yudha->setEmail("yudha.r.ananta@gmail.com");
// $yudha->setTelepon(2110010430);
$yudha->print();
