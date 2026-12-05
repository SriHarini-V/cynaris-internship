
// 1. ES6+ Variables, Arrow Functions & Template Literals

const studentName = "Harini";

const greet = (name) => {
    return `Hello ${name}! Welcome to JavaScript ES6+`;
};

console.log(greet(studentName));


// 2. Dataset for Array Methods

const products = [
    { name: "Laptop", price: 45000, category: "Electronics" },
    { name: "Mouse", price: 500, category: "Accessories" },
    { name: "Keyboard", price: 1200, category: "Accessories" },
    { name: "Mobile", price: 25000, category: "Electronics" }
];


// 3. map() - Get all product names

const productNames = products.map(product => product.name);

console.log("Product Names:", productNames);


// 4. filter() - Get products above Rs. 1000

const expensiveProducts = products.filter(
    product => product.price > 1000
);

console.log("Expensive Products:", expensiveProducts);


// 5. reduce() - Calculate total price

const totalPrice = products.reduce(
    (total, product) => total + product.price,
    0
);

console.log("Total Price:", totalPrice);


// 6. Object Destructuring

const student = {
    name: "Harini",
    age: 20,
    course: "Computer Science"
};

const { name, age, course } = student;

console.log("Student:", name);
console.log("Age:", age);
console.log("Course:", course);


// 7. Array Destructuring

const colors = ["Red", "Blue", "Green"];

const [firstColor, secondColor, thirdColor] = colors;

console.log("Colors:", firstColor, secondColor, thirdColor);


// 8. Event Listener - Interactive Component

const button = document.getElementById("greetBtn");
const output = document.getElementById("output");

button.addEventListener("click", () => {
    output.textContent = `Hello ${studentName}! I am learning Full Stack Development.`;
});
