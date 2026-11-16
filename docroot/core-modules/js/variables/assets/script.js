/**
 * Storing information using let and var keywords
 */

// Declaring values of strings, numbers, and an object. Finally, initializing them using let
let myName = "Melo";
let myDog = { name: "Spot", breed: "Dalmation"};
let myAge = 26;
let myNumber = 456;

// Updating previously initialized variables
myName = "Boris";
myDog = "Cooper";
myNumber = "123";

/* Try typing these lines in the web browser's console. */
myName;
myDog;
myNumber;


// Constants

/**
 * Constants are like variables except that...
 * 
 * 1. The value must be declared AND initialized
 * 
 * 2. Changing the value of the constant is DISALLOWED
 * 
 */


// This will throw an error. "Uncaught TypeError: invalid assignment to const 'number'"
const number = 1;
number = 2;


/**
 * Constants can be updated, added, or removed unless it's an object.
 * Because the constant is still pointing to the same
 * object rather than the content itself.
 */
const bird = { species: "Kestrel" };
bird.species = "Striated Caracara";

