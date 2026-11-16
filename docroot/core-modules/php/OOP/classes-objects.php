<?php

/** Classes and Objects */

// Basic class with properties and methods.
class Hello {
    public $greeting = "Hello, world!\n";

    public function displayGreeting() {
        echo $this->greeting;
    }
}
$hello = new Hello();
$hello->displayGreeting(); // Outputs "Hello, world!"!
echo nl2br("\n");
var_dump($hello);
echo nl2br("\n");


/**
 * Creating new instances using the Test class.
 * 
 * There are different ways to create a new instance of a class
 * 
 * 1. Simply by the class name.
 * 2. Through the variable containing an object.
 * 3. By the class method.
 * 4. Through the child class method.
 * 5. A string containing the name of the class.
 */

 class Test {

    public static function getNew() {
        return new static();
    }

 }

 class Child extends Test {}

 
 $object_1 = new Test(); // By the class name.
 
 $object_2 = new $object_1(); // Through the variable containing an object.
 var_dump($object_2 !== $object_1);
 echo nl2br("\n\n");

 $object_3 = Test::getNew(); // By the class method.

 $object_4 = Child::getNew(); // Through the child class method.
 
 $className = "Test"; // String containing the name of the class.
 $object_5 = new $className(); // This will be a new instance of 'Test';

 /**
  * Properties and Methods
  * 
  * Properties are just like variables, they hold information you need to use.
  * Methods on the other hand, performs actions on an object's properties. They're
  * similar to functions.
  *
  * Properties and methods live in separate 'namespaces' so properties and methods
  * can have the same name, they have the same notation, but the way they're called
  * depends on whether they are a property or a method. Take note...
  */

  class Foo {
    public $bar = "Property";

    public function bar() {
        return 'method';
    }
  }

  $foo = new Foo();

  echo $foo->bar; // Calling a property.
  
  echo nl2br("\n");

  echo $foo->bar(); // Calling a method.




 


