<?php
#contoh Abstract Class
abstract class kendaraan{

    abstract public function berjalan();

}


#contoh child class
class mobil extends kendaraan{

    public function  berjalan () {
        echo "Mobil berjalan di jalan raya";
    }
}

class kapal extends kendaraan {

    public function berjalan () {
        echo "Kapan berlayar di laut";
    } 

}


#proses pemanggilan
$mobil =  new mobil();
$kapal = new kapal();

$mobil->berjalan();
echo "<br>";

$kapal->berjalan();
?>