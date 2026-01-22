<?php
class Mahasiswa {
    public $nama;

    public function tampilkanNama() {
        return "Nama Mahasiswa: " . $this->nama;
    }
}

$mhs = new Mahasiswa();
$mhs->nama = "Budi Santoso";
echo $mhs->tampilkanNama() . "<br>";
?>