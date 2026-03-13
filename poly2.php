<?php
#implementasi interface
interface pembayaran {
    public function proses_pembayaran();

}

#contoh implementasi class
class transfer_bank implements pembayaran {
    public function proses_pembayaran() {
        echo "Pembayaran melalui Transfer Bank:";
    }
}

class Ewallet implements pembayaran {
    public function proses_pembayaran(){
        echo "Pembayaran melalui E-Wallet";
    }
}

class Kartu_Kredit implements pembayaran {
    public function proses_pembayaran(){
        echo "Pembayaran melalui E-Wallet";
    }
}

#contoh pemanggilan
$p1 = new transfer_bank();
$p2 = new Ewallet();
$p3 = new Kartu_Kredit();

$p1->proses_pembayaran();
echo "<br>";

$p2->proses_pembayaran();
echo "<br>";

$p3->proses_pembayaran();
?>
