<?php

class bangundatar {

    public function hitungluas(){
        echo "menghitung luas bangun datar";
    }
}

class persegi extends bangundatar {

    public function hitungluas(){
        $sisi = 4;
        $luas = $sisi * $sisi;
        echo "luas persegi = " . $luas;
    }
}

class lingkaran extends bangundatar {

    public function hitungluas(){
        $r = 7;
        $luas = 3.14 * $r * $r;
        echo "luas lingkaran = " . $luas;
    }
}

class segitiga extends bangundatar {

    public function hitungluas(){
        $alas = 6;
        $tinggi = 8;
        $luas = 0.5 * $alas * $tinggi;
        echo "luas segitiga = " . $luas;
    }
}


$persegi = new persegi();
$lingkaran = new lingkaran();
$segitiga = new segitiga();


$persegi->hitungluas();
echo "<br>";

$lingkaran->hitungluas();
echo "<br>";

$segitiga->hitungluas();

?>