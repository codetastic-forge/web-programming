/** Declaring Strings */

// Here is an example. Even storing this in another string will still work.
const string = "The revolution will not be televised.";
const badString = string;
console.log(badString);


/**
 * This is wrong. These will throw errors.
 * 
 * const badString1 = This is a test; - no quotations
 * const badString2 = 'This is a test; - missing quotation at the end
 * const badString3 = This is a test'; - missing quoation at the beginning
 */

// You can use single quotes, double quotes, and backticks
const single = 'Single quotes';
const double = "Double quotes";
const backtick = `Backtick`;

console.log(single);
console.log(double);
console.log(backtick);

// You must the same character for the start and end of a string.
// const badQuotes = 'This is not allowed!";

/** Embedding JavaScript */

// With template literals, you can pass variables to other strings and write them out.
const name = "Gene";
const greeting = `Hello ${name}`;
console.log(greeting); // "Hello, Chris"

// This example joins two variables
const one = "Hello, ";
const two = "how are you?"
const joined = `${one}${two}`;
console.log(joined) // Result is "Hello, how are you?"

// Concatenation using '+'
const greeting2 = "Hello";
const name2 = "Bob";
console.log(greeting2 + ", " + name2);

// However, using template literals makes your code more readable and neat
const greeting3 = "Howdy";
const name3 = "Ramesh";
console.log(`${greeting3}, ${name3}`);

// Including expressions in strings
const song = "Fight the Youth";
const score = 9;
const highestScore = 10;
const output = `I like the song ${song}. I gave it a score of ${
  (score / highestScore) * 100
}%.`;
console.log(output); // "I like the song Fight the Youth. I gave it a score of 90%."

/** Multiline Strings */

// Template literals respect line breaks in the source code
const newline = `One day you finally knew
what you had to do, and began,`;
console.log(newline);

/*
Will print...

"One day you finally knew
what you had to do, and began,""
*/

// To achieve the same result. In a normal string we need to use a linebreak (\n)
const newline2 = "One day you finally knew\nwhat you had to do, and began,";
console.log(newline2);

/*
Will also print...

"One day you finally knew
what you had to do, and began,""
*/

/** How to include actual quotes in strings */

// You can use one quote and then the other quote for the string
const goodQuotes1 = 'She said "I think so!"';
const goodQuotes2 = `She said "I'm not going in there!"`;

// Another way is to use the same quote, escape the quote using a backslash
const bigmouth = 'I\'ve got no right to take my place…';
console.log(bigmouth);

/** Numbers vs. Strings */

/**
 * When you try to concatenate a number and
 * a string, you might think it will throw an error.
 * Actually, it just works fine and the number will be
 * included in the string so...
*/

// This
const coolBandName = "Front ";
const number = 242;

// Will be this
console.log(coolBandName + number); // This becomes "Front 242"


// To convert a string with numerical values use the Number() function.
const myString = "123"
const myNum = Number(myString);
console.log(typeof myNum);

// To convert a numerical value into a string use the String() function.
const myNum2 = 123;
const myString2 = String(myNum2);
console.log(typeof myString2);

