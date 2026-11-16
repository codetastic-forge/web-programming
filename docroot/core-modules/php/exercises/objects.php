<?php
class Car {

    public int $make_year;
    public string $brand;
    public string $model;
    
    public function __construct($make_year, $brand, $model) {
        $this->make_year = $make_year;
        $this->brand = $brand;
        $this->model = $model;
    }

    public function print_details() {
        echo nl2br("This car is a" . " " . $this->make_year . " " . $this->brand . " " . $this->model . ".\n");
    }
}

$toyota = new Car(2026, "Toyota", "GR Supra");
$toyota->print_details();
?>