<?php
  // Part One:
  // Declare the variable 'string' and assign it a value.
  // The <br> is the HTML equivalent to a new line.
  $string = "Hello World!<br>";

  // You can echo the variable, similar to the way you would echo a string.
  echo $string;

  // You could also use print.
  print $string;

  // Or, if you are familiar with C, printf can be used too.
  printf('%s', $string);

  // Part Two
  // variables can be updated with new values as it's being interpreted.
  $kitchen_stuff = 'cup';
  $kitchen_stuff = 'fork';

  // Single quotes prints variables as is
  $bathroom_stuff = 'toothbrush'; 
  $kitchen_stuff = 'cup $bathroom_stuff<br>';
  //$kitchen_stuff contents is now '''cup $bathroom_stuff'''

  echo $kitchen_stuff;
  // Double quotes can print variable's value.
  $bathroom_stuff = 'toothbrush'; 
  $kitchen_stuff = "cup $bathroom_stuff<br>";

  // $kitchen_stuff contents is now '''cup toothbrush'''
  echo $kitchen_stuff;

  // Part Three
  // Arrays is this big container with many containers within, or 'shelves with items' so to speak.
  $kitchen_stuff = array(
    'clean_cup' => 'the clean cup',
  );
