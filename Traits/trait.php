<?php

trait Incasso {

    public $euro;

    public function setIncasso($euro){ 
        $this ->euro = $euro;
    }

    public function getIncasso()
    {
        return "l'incasso è stato di" . $this->euro;
    }
}