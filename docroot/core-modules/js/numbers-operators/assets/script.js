// Numbers

/**
 * There are two basic types of numbers. Integers and decimals.
 * Unlike Integers decimals contain a fractional part which allows
 * us humans to be more precise with calculations.
 * 
 * In JavaScript you don't need to specify the number type
 * when declaring and initializing a variable. 
 * You can initialize an integer decimal or floating point number
 * by using the simple Number data type.
 */

// Declaring and initializing Number variables
const myInteger = 5;
const myFloating = 6.667;
const mySecondInteger = 8;
const mySecondFloating = 10.558

/* Useful Number methods */

// To round a decimal to a fixed number use toFixed()
const lotsOfDecimal = 1.7665849587;
const twoDecimalPlaces = lotsOfDecimal.toFixed(2);

// How to convert strings to Number data types
let myNumber = "74";
myNumber += 3; // This becomes "743" because myNumber is a string!

// Do this instead
myNumber = "74";
myNumber = Number(myNumber) + 3; // This gives us the correct result. 77!


/* Arithmetic Operators */

const num1 = 10;
const num2 = 50;

/**
 * Addition: Adds two numbers together. 
 * num1 + num2 = 60
 * 
 * Subtraction: Subtracts the right number from the left. 
 * num2 - num1 = 40
 * 
 * Multiplication: Multiplies two numbers together. 
 * num1 * num2 = 500
 * 
 * Division: Divides the left number by the right. 
 * num2 / num1 = 5
 * 
 * Remainder: Returns the remainder left. 
 * num2 % num1 = 5
 * 
 * Exponent: Raises the base number to a given power. 
 * num1 ** 3 = 1000
 */


/* Increment and decrement Operators */

let count = 0;

// To increment or increase the value by 1, use the ++ operator. count = 1;
count++;

// To decrement or decrease the value by 1, use the -- operator. count = 0;
count--;

/* Assignment Operators */

/**
 * Assignment operators are operators that assign a value to a variable. 
 * We have already used the most basic one, =, many times, it assigns -
 * the variable on the left the value stated on the right:
 */

let x = 3; // x contains the value 3
let y = 4; // y contains the value 4
x = y; // x now contains the same value y contains, 4

// More complex type of assignment operators //

// Addition Assignment, shortcut for x = x + 4.
x += 4;

// Subtraction Assignment, shortcut for x = x - 3.
x -= 3;

// Multiplication Assignment, shortcut for x = x * 3.
x *= 3;

// Division Assignment, shortcut for x = x / 5.
x /= 5;