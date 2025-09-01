<?php
    require_once('mobil.php');
    class Bus extends Mobil{
        public $roda = 6;
        public $bahanbakar ="Solar";

        public function Jalan(){
            echo "Mobil Berjalan";
        }
    }


?>