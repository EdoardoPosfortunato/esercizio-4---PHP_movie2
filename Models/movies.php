<?php

class Movie {

    use Incasso;
     //variabilki di istanza
    public $name;
    public $regista;
    public $anno;
    public $generi = [];

    //creo il costruttore
    function __construct($_name, $_regista, $_anno, Genre $_generi) {

        $this -> name = $_name;
        $this -> regista = $_regista;
        $this ->anno = $_anno;
        $this ->generi = $_generi;

    }

    public function getMovie () { 
        return "Titolo: " . $this->name;
    }

}