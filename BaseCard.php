<?php

class BaseCard {

    private int $value;
    private int $number;
    private string $suit;

    public function __construct($value, $number, $suit) {
        $this->value = $value;
        $this->number = $number;
        $this->suit = $suit;
    }

    public function getter($data) {
        return $this->$data;
    }

    public function setter($data) {
        $this->data = $data;
    }

    

}

