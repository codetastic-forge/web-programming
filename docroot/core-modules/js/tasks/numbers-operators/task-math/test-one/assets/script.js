let finalResult;
let evenOddResult;

// Don't edit the code above here!

// Add your code here

let num1 = 6;
let num2 = 2;
let num3 = 10;
let num4 = 4;

finalResult = num1 + num2;
num3 -= num4;
finalResult *= num3;
evenOddResult = finalResult % 2;


// Don't edit the code below here!

const section = document.querySelector("section");
const para1 = document.createElement("p");
const finalResultCheck =
  finalResult === 48 ? `Yes, well done!` : `No, it is ${finalResult}`;
para1.textContent = `Is the finalResult 48? ${finalResultCheck}`;
const para2 = document.createElement("p");
const evenOddResultCheck =
  evenOddResult === 0
    ? "The final result is even!"
    : "The final result is odd. Hrm.";
para2.textContent = evenOddResultCheck;
section.appendChild(para1);
section.appendChild(para2);