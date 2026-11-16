/* Variable Scopes */

/**
 * Variable scopes determines the accessibility based on the
 * different parts of the code from where the variable is declared/initialized.
 * 
 * There are three main parts to a scope we have the...
 * 
 * Global Scope: The default scope of all code in the script. Variables declared
 * outside of functions or blocks can be accessed anywhere.
 * 
 * Module Scope: The scope for code running in module mode.
 * 
 * Function Scope: The scope created with a function using brackets. Variables declared
 * within a function scope can only be accessed within the function.
 * 
 * Block Scope: Variables declared inside a block can only be accessed within that block.
 * (e.g. A variable declare in an if statement, for loop, while loop).
 * 
 * Local Scope: Referring to either function or block scope.
 * Variables with limited access.
 * 
 * 
 * Below we have two examples of how a function scope works!
 */

/** 
 * The variable x CANNOT be accessed or used outside of this function scope.
 * The code is invalid.
 */
function exampleA() {
  const x = "declared inside function"; // x can only be used in exampleFunction
  console.log("Inside function");
  console.log(x);
}

// console.log(x); Causes error - Uncaught reference error x is not defined.


/** 
 * Below, the variable y is now on a global scope and can be accessed ANYWHERE.
 * The code is valid.
 */
const y = "declared outside function";

exampleA();

function exampleB() {
  console.log("Inside function");
  console.log(y); // Will work due to being in the global scope.
}

console.log("Outside function");
console.log(y); // Will work too.

/** More about the block scope */

/**
 * Variables declared with the keywords 'let' and 'const' have block scope.
 * Variables declared with 'var' DOES NOT. So...
 */

// variable z is declared within a statement block
if (!z) {
  var z = "Declared within a statement block";
}

console.log(z); // But this still works!