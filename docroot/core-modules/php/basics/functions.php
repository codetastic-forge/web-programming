<?php

// define a function called `sum` that will
// receive a list of numbers as an argument.
function sum($numbers) {

    $sum = 0;

    foreach($numbers as $number) {
        $sum += $number;
    }
    return $sum;
}

$my_numbers = [2,4,6,8,10];
echo sum($my_numbers);
echo nl2br("\n");


/** 
 * 
 * Function parameters and arguments
 * 
 * Parameters in PHP specify the input that the function expect to receive when it is called.
 * They can be strings, variables, arrays, objects and more!
 */

 // A function called with many arguments.
 function takes_many_args (
    $first_arg,
    $second_arg, 
    $a_very_long_argument_name, 
    $arg_with_default = 5, 
    $again = 'a default string', // This trailing comma was not permitted before 8.0.0.
    ) {

    }

 /**
  * 
  * Passing arguments by reference
  *
  * By default, function parameters are passed by value.
  * This is so that values outside the function does not get changed.
  * To allow a function to modify it's arguments they must be passed as a reference.
  * To do this you would place an ampersand behind the declared argument.
  *
  * DO NOT pass a constant expression to a parameter that expects to be passed as a reference!
  */

  // Argument of $string is passed by reference using the ampersand.
  function add_some_extra(&$string) {
    $string .= "and something extra.";
  }

  $myStr = "This is a string, ";
  add_some_extra($myStr);
  echo $myStr;
  echo nl2br("\n");

  /**
   * 
   * Default Parameter Values
   * 
   * You can assign default values to parameters as you would when assigning -
   * values to variables. The default is only used when the function passes
   * NO values. Passing 'null' in the function call omits the default value, -
   * while passing any other value will overwrite the default value.
   */

  function makeCoffee($type = "cappuccino") {
    return nl2br("Making a cup of $type.\n");
  }
  echo makeCoffee();
  echo makeCoffee(null);
  echo makeCoffee("Dark");
  echo makeCoffee("Coffee With Cream");
  echo makeCoffee("espresso");

  // Using non-scalar types as default values such as arrays, and 'null'
  function makeCoffeeNonScalar($types = array("cappuccino"), $coffeeMaker = NULL) {
    $device = is_null($coffeeMaker) ? "hands" : $coffeeMaker;
    return nl2br("Making a cup of " . join(", ", $types) . " with $device.\n");
  }
  echo makeCoffeeNonScalar();
  echo makeCoffeeNonScalar(array("cappuccino", "lavazza"), "teapot");


  // Using objects as default values
  class DefaultCoffeeMaker {

    public function brew() {
      return nl2br("Making Coffee.\n");
    }
  }

  class FancyCoffeeMaker {

    public function brew() {
      return nl2br("Crafting a beautiful coffee just for you.\n");
    }
  }

  function makeCoffeeObject($coffeeMaker = new DefaultCoffeeMaker) {
    return $coffeeMaker->brew();
  }
  echo makeCoffeeObject();
  echo makeCoffeeObject(new FancyCoffeeMaker);

  /**
   * Named Arguments
   * 
   * Named arguments allowed passing arguments to a function - 
   * based on parameter name, rather than the parameter position.
   * This makes the arguments self-documenting and order-independent.
   * This feature has been made available at PHP: 8.0.0.
   */
  
  function namedParameters(int $param_1, int $param_2) {
    return $param_1 . " " . $param_2;
  }
  
  // Both of these are fine
  echo namedParameters(param_1: 1, param_2: 2);
  echo namedParameters(param_2: 1, param_1: 2);




?>