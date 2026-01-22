<?php
class Buku {
    public $judul;
    public $pengarang;

    // Magic method constructor
    public function __construct($judul, $pengarang) {
        $this->judul = $judul;
        $this->pengarang = $pengarang;
    }

    public function infoBuku() {
        return "Buku: $this->judul, Pengarang: $this->pengarang";
    }
}

$buku1 = new Buku("Laskar Pelangi", "Andrea Hirata");
echo $buku1->infoBuku() . "<br>";
?>