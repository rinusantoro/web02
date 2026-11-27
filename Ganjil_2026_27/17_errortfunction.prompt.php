<?php
class Mahasiswa {
    public $nama ="Sonasa";
    
    public function tampilkanNama(){
    echo "Nama: ". $this->nama;
    }

    public function tampilkanAlamat(){
    echo "Alamat: Tangsel";
    }


    }

$mhs = new Mahasiswa();
$mhs->tampilkanNama();
$mhs->tampilkanAlamat();

?>
