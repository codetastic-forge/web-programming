/** String Methods */

/**
 * Most values can be used as if they are objects in JavaScript.
 * According to what data type the variable is assigned to each and every type
 * or object type has properties and methods that you can access.
 * 
 * This string variable can use properties and methods from the String object.
 */

const string = "This is my string";

/** 
 * Of course this isn't an object, but the object type
 * or data type is string and if you go to the String object page
 * you can see a list of properties and methods you can use with
 * a string.
 * 
 * Let's take a look at the example below!
 */

// To find the length of a string use the length() method.
const browserType = "mozilla";
console.log("The length of this String is " + browserType.length + " characters!"); // Returns 7 because there are 7 characters in this string.


/**
 * Retrieving a specific character
 * 
 * To retrieve a specific character within a given string
 * use the straight brackets and type in the position for the
 * character of choice.
 * 
 * Remember computers starts counting from 0 NOT 1!
 */
const letter = browserType[0];
console.log(letter);

// This is a 'shorthand' to find the last character in a string.
const lastCharacter = browserType[browserType.length - 1];
console.log(lastCharacter);


/**
 * Test to see if a string contains a substring
 * 
 * Sometimes you might want to find a smaller string within a string.
 * This can be done using the includes() method.
 * 
 * If you need to know what the string starts or ends with you can use
 * 
 * startsWith()
 * 
 * endsWith()
 */

if (browserType.includes("zilla")) {
  console.log("Found zilla!");
} else {
  console.log("No zilla here!");
}

if (browserType.startsWith("zilla")) {
  console.log("It starts with zilla!");
} else {
  console.log("It DOESN'T start with zilla!");
}

if (browserType.endsWith("zilla")) {
  console.log("It ends with zilla!");
} else {
  console.log("It DOESN'T end with zilla!");
}

/**
 * Finding the position of a substring in a string.
 * 
 * You can find the position of a substring in a string using the indexOf() method.
 * This method takes two parameters, the substring you are searching for and the -
 * starting point of the search. 
 * 
 * indexOf(substring, startingPoint)
 */

const tagline = "MDN - Resources for developers, by developers";
console.log(tagline.indexOf("developers")); // Position is 20.

// This will return -1 because the substring "x" DOES NOT EXIST.
console.log(tagline.indexOf("x")); // Position is -1.

/**
 * How to go about finding subsequent occurrences in a string.
 * 
 * You can do this by finding the first occurrence. Get the position of -
 * the first occurrence and use it to find the next occurrence.
 */

// First and second occurrence of the string 'developers'.
const firstOcurrence = tagline.indexOf("developers");
const secondOccurrence = tagline.indexOf("developers", firstOcurrence + 1);

console.log(firstOcurrence); // Position is 20.
console.log(secondOccurrence); // Position is 35.
