<?php

interface notifikasi {
    public function kirim();
}


class email implements notifikasi {

    public function kirim(){
        echo "notifikasi dikirim melalui email <br>";
    }
}


class sms implements notifikasi {

    public function kirim(){
        echo "notifikasi dikirim melalui sms <br>";
    }
}


class whatsapp implements notifikasi {

    public function kirim(){
        echo "notifikasi dikirim melalui whatsapp <br>";
    }
}


$email = new email();
$sms = new sms();
$whatsapp = new whatsapp();


$email->kirim();
$sms->kirim();
$whatsapp->kirim();

?>