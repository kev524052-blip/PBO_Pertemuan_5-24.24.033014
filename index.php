<?php

require_once __DIR__ . '/Pegawai.php';
require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

echo "====================================" . PHP_EOL;
echo "       SISTEM PENGGAJIAN SEKOLAH" . PHP_EOL;
echo "====================================" . PHP_EOL;

$sekolah = new Sekolah();

// Membuat data pegawai
$guru = new Guru("Budi Santoso", 4000000, 1000000);

$staf = new Staf("Andi Wijaya", 3000000, 500000);

$honorer = new Honorer("Siti Aminah", 50, 35000);

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan seluruh pegawai
echo PHP_EOL . "=== DAFTAR PEGAWAI ===" . PHP_EOL;

$sekolah->tampilkanPegawai();

// Menampilkan total gaji
echo PHP_EOL . "=== TOTAL GAJI SEKOLAH ===" . PHP_EOL;

echo "Total Gaji : Rp " .
    number_format($sekolah->totalGaji(), 0, ',', '.') .
    PHP_EOL;

echo "====================================" . PHP_EOL;
echo "          PROGRAM SELESAI" . PHP_EOL;
echo "====================================" . PHP_EOL;
