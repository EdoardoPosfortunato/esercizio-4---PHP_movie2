<?php

$movies = [
    $dragonTrainer = new Movie("Dragon Trainer", "Zio Tom", "2011", new Genre(["Animazione", "Fantasy"])),
    $ratatuille = new Movie("Ratatuille", "Zio Frank", "2015", new Genre(["Animazione", "Cucina"]))
];
 
$ratatuille->setIncasso("50mil");

// var_dump($dragonTrainer);
// var_dump($ratatuille);