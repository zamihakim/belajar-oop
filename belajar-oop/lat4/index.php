<?php
include_once "Mahasiswa.php";
include_once "MahasiswaTransfer.php";
include_once "MataKuliah.php";

$makul_1 = new MataKuliah();
$makul_2 = new MataKuliah();

$daftar_nilai = [
    "1" => ["sks" => 2, "nilai" => "A"],
    "2" => ["sks" => 3, "nilai" => "B"],
    "3" => ["sks" => 2, "nilai" => "C"],
];

$mahasiswa_1 = new MahasiswaTransfer($daftar_nilai);

$makul_1->setData("A11.12345", "Pemrograman Berbasis Web");
$makul_2->setData("A11.12346", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2023.12345", "Aprilyani Nur Safitri", [$makul_1, $makul_2], "1998-05-18");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";