<?php
class buah2
{
    public $name;
    public $warna;
    public $berat;

    public function set_name($n) {
        $this->name = $n;
    }
    public function set_color($n) { 
        $this->warna = $n;
    }
    public function set_weight($n) {   
        $this->berat = $n;
    }
}

$mango = new buah2();
$mango->set_name('Mango');
$mango->set_color('Yellow'); 
$mango->set_weight('300');

echo "<h3>Hasil buah2.php (Sudah Diperbaiki)</h3>";
echo "Nama Buah: " . $mango->name . "<br>";
echo "Warna: " . $mango->warna . "<br>";
echo "Berat: " . $mango->berat . " gram<br>";