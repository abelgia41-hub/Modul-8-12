<?php
require_once 'kelas/akunBank.php';

$data1 = new akunBank("801", 10000);
$data1->setNama("Ahmad");

$data2 = new akunBank("802", 50000);
$data2->setNama("Siti");

echo "<h3>Transaksi Bank - " . $data1->getNama() . " (" . "No Akun: 801)</h3>";
echo "Saldo Awal: Rp " . $data1->getJmlUang() . "<br>";

$data1->tambahUang(5000);
echo "Setelah Nabung Rp 5000: Rp " . $data1->getJmlUang() . "<br>";

$data1->kurangiUang(2000);
echo "Setelah Tarik Rp 2000: Rp " . $data1->getJmlUang() . "<br>";
echo "Pajak yang harus dibayar (11%): Rp " . $data1->hitungPajak() . "<br>";

echo "<hr>";

echo "<h3>Transaksi Bank - " . $data2->getNama() . " (" . "No Akun: 802)</h3>";
echo "Saldo Sekarang: Rp " . $data2->getJmlUang() . "<br>";
echo "Pajak yang harus dibayar (11%): Rp " . $data2->hitungPajak() . "<br>";