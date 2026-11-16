<?php
class Student {

    public $first_name;
    public $last_name;
    private $full_name;

    // constructor
    public function __construct(string $first_name, string $last_name) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $full_name = $this->first_name . " " . $this->last_name;
    }

    // for external use
    public function say_name() {
        echo nl2br("My name is " . $this->full_name() . ".\n");
    }

    // for internal use
    private function full_name() {
        return $this->first_name . " " . $this->last_name;
    }
}

$alex = new Student("Alex", "Jones");
$alex->say_name();

class MathStudent extends Student {
    function sum_numbers($first_number, $second_number) {
        $sum = $first_number + $second_number;
        echo $this->first_name . " says that " . $first_number . " + " . $second_number . " is " . $sum;
    }
}

$eric = new MathStudent("Eric", "Chang");
$eric->say_name();
$eric->sum_numbers(3, 5);
?>