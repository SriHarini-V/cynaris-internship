
// Week 2 - Day 4: DOM Manipulation
// Dynamic To-Do List Application

const taskInput = document.querySelector("#taskInput");
const addTaskBtn = document.querySelector("#addTaskBtn");
const taskList = document.querySelector("#taskList");
const taskCount = document.querySelector("#taskCount");

// Load tasks from localStorage
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

// Save tasks
const saveTasks = () => {
    localStorage.setItem("tasks", JSON.stringify(tasks));
};

// Update task count
const updateTaskCount = () => {
    const remaining = tasks.filter(task => !task.completed).length;
    taskCount.textContent = `Remaining Tasks: ${remaining}`;
};

// Display tasks
const renderTasks = () => {
    taskList.innerHTML = "";

    tasks.forEach(task => {
        const li = document.createElement("li");
        li.dataset.id = task.id;

        if (task.completed) {
            li.classList.add("completed");
        }

        const span = document.createElement("span");
        span.textContent = task.text;
        span.classList.add("task-text");

        const completeBtn = document.createElement("button");
        completeBtn.textContent = task.completed ? "Undo" : "Complete";
        completeBtn.classList.add("complete-btn");
        completeBtn.dataset.action = "toggle";

        const deleteBtn = document.createElement("button");
        deleteBtn.textContent = "Delete";
        deleteBtn.classList.add("delete-btn");
        deleteBtn.dataset.action = "delete";

        li.appendChild(span);
        li.appendChild(completeBtn);
        li.appendChild(deleteBtn);

        taskList.appendChild(li);
    });

    updateTaskCount();
};

// Add new task
const addTask = () => {
    const text = taskInput.value.trim();

    if (text === "") {
        alert("Please enter a task!");
        return;
    }

    const newTask = {
        id: Date.now().toString(),
        text: text,
        completed: false
    };

    tasks.push(newTask);

    saveTasks();
    renderTasks();

    taskInput.value = "";
};

// Event listener for Add button
addTaskBtn.addEventListener("click", addTask);

// Add task using Enter key
taskInput.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        addTask();
    }
});

// Event delegation for Complete and Delete
taskList.addEventListener("click", (event) => {
    const button = event.target.closest("button");

    if (!button) return;

    const li = button.closest("li");
    if (!li) return;

    const taskId = li.dataset.id;
    const action = button.dataset.action;

    if (action === "toggle") {
        tasks = tasks.map(task => {
            if (task.id === taskId) {
                return {
                    ...task,
                    completed: !task.completed
                };
            }
            return task;
        });
    }

    if (action === "delete") {
        tasks = tasks.filter(task => task.id !== taskId);
    }

    saveTasks();
    renderTasks();
});

// Restore saved tasks when page loads
renderTasks();
