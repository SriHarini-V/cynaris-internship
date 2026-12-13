
// Week 2 - Day 3: JavaScript Fundamentals
// Cynaris Internship

// 1. Arrow Function - Add two numbers
const add = (a, b) => a + b;
console.log("1. Addition:", add(10, 20));

// 2. Arrow Function - Find square
const square = (num) => num * num;
console.log("2. Square:", square(5));

// 3. Default Parameters - Greet user
const greet = (name = "Guest") => {
    return `Hello, ${name}! Welcome to JavaScript.`;
};
console.log("3. Greeting:", greet("Harini"));
console.log(greet());

// 4. Rest Operator - Calculate total
const calculateTotal = (...numbers) => {
    return numbers.reduce((total, num) => total + num, 0);
};
console.log("4. Total:", calculateTotal(10, 20, 30, 40));

// 5. Spread Operator - Merge arrays
const mergeArrays = (arr1, arr2) => {
    return [...arr1, ...arr2];
};
console.log("5. Merged Array:", mergeArrays([1, 2, 3], [4, 5, 6]));

// 6. Array Method - Find maximum number
const findMaximum = (numbers) => {
    return Math.max(...numbers);
};
console.log("6. Maximum:", findMaximum([10, 45, 23, 89, 12]));

// 7. Filter Method - Find even numbers
const findEvenNumbers = (numbers) => {
    return numbers.filter(num => num % 2 === 0);
};
console.log("7. Even Numbers:", findEvenNumbers([1, 2, 3, 4, 5, 6, 7, 8]));

// 8. Objects - Student details
const student = {
    name: "Harini",
    department: "BE CSE",
    year: 2,
    displayDetails() {
        return `${this.name} - ${this.department} - Year ${this.year}`;
    }
};
console.log("8. Student Details:", student.displayDetails());

// 9. Promise - Asynchronous operation
const getMessage = () => {
    return new Promise((resolve, reject) => {
        const success = true;

        if (success) {
            resolve("Promise executed successfully!");
        } else {
            reject(new Error("Promise failed!"));
        }
    });
};

getMessage()
    .then(message => console.log("9. Promise:", message))
    .catch(error => console.error("Promise Error:", error.message));

// 10. Fetch API - Async/Await with error handling
const fetchUsers = async () => {
    try {
        const response = await fetch(
            "https://jsonplaceholder.typicode.com/users"
        );

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const users = await response.json();

        console.log("10. API Users:");

        users.forEach(user => {
            console.log(`Name: ${user.name}, Email: ${user.email}`);
        });

        return users;

    } catch (error) {
        console.error("API Error:", error.message);
    }
};

fetchUsers();

// Additional: Promise-based API call using then() and catch()
fetch("https://jsonplaceholder.typicode.com/posts/1")
    .then(response => {
        if (!response.ok) {
            throw new Error("Failed to fetch post");
        }
        return response.json();
    })
    .then(data => console.log("Promise API Result:", data))
    .catch(error => console.error("Promise API Error:", error.message));
