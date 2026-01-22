<?php
class Mobil {
    public $merk;

    public function infoMobil() {
        return "Merk Mobil: " . $this->merk;
    }
}

$mobilA = new Mobil();
$mobilA->merk = "Toyota";

$mobilB = new Mobil();
$mobilB->merk = "Honda";

echo $mobilA->infoMobil() . "<br>";
echo $mobilB->infoMobil() . "<br>";
?>