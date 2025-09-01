<?php

    require_once('mobil.php');
    require_once('bus.php');
    $mobil = new Mobil("Avanza");
    echo "Nama Mobil = ".$mobil->name ."<br>";
    echo "Jumlah Roda = ".$mobil->roda ."<br>";
    echo " Bahan Bakar = ". $mobil->bahanbakar ."<br>";
    echo "Jumlah Spion = " . $mobil->spion ."<br><br>";

    $bus = new Bus("Mini Bus");
    echo "Nama Mobil = ".$bus->name ."<br>";
    echo "Jumlah Roda = ".$bus->roda ."<br>";
    echo " Bahan Bakar = ". $bus->bahanbakar ."<br>";
    echo "Jumlah Spion = " . $bus->spion ."<br>";
    echo $bus->Jalan();

?>