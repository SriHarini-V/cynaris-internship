
const transactionForm = document.querySelector("#transactionForm");
const descriptionInput = document.querySelector("#description");
const amountInput = document.querySelector("#amount");
const typeInput = document.querySelector("#type");

const balanceDisplay = document.querySelector("#balance");
const incomeDisplay = document.querySelector("#income");
const expenseDisplay = document.querySelector("#expense");

const transactionList = document.querySelector("#transactionList");
const emptyMessage = document.querySelector("#emptyMessage");

// Restore transactions from localStorage
let transactions = JSON.parse(
    localStorage.getItem("transactions")
) || [];

// Format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat("en-IN", {
        style: "currency",
        currency: "INR"
    }).format(amount);
};

// Save transactions
const saveTransactions = () => {
    localStorage.setItem(
        "transactions",
        JSON.stringify(transactions)
    );
};

// Calculate and display summary
const updateSummary = () => {
    const income = transactions
        .filter(item => item.type === "income")
        .reduce((total, item) => total + item.amount, 0);

    const expense = transactions
        .filter(item => item.type === "expense")
        .reduce((total, item) => total + item.amount, 0);

    const balance = income - expense;

    balanceDisplay.textContent = formatCurrency(balance);
    incomeDisplay.textContent = formatCurrency(income);
    expenseDisplay.textContent = formatCurrency(expense);
};

// Display transaction history
const renderTransactions = () => {
    transactionList.innerHTML = "";

    emptyMessage.style.display =
        transactions.length === 0 ? "block" : "none";

    transactions.forEach(transaction => {
        const li = document.createElement("li");

        li.classList.add(
            "transaction",
            transaction.type === "income"
                ? "income-item"
                : "expense-item"
        );

        li.dataset.id = transaction.id;

        const info = document.createElement("div");
        info.classList.add("transaction-info");

        const name = document.createElement("strong");
        name.textContent = transaction.description;

        const date = document.createElement("small");
        date.textContent = transaction.date;

        info.appendChild(name);
        info.appendChild(date);

        const amount = document.createElement("strong");

        amount.textContent =
            `${transaction.type === "income" ? "+" : "-"}${formatCurrency(transaction.amount)}`;

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";
        deleteButton.classList.add("delete-btn");
        deleteButton.dataset.action = "delete";

        li.appendChild(info);
        li.appendChild(amount);
        li.appendChild(deleteButton);

        transactionList.appendChild(li);
    });

    updateSummary();
};

// Add transaction
transactionForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const description = descriptionInput.value.trim();
    const amount = Number(amountInput.value);
    const type = typeInput.value;

    if (!description || !Number.isFinite(amount) || amount <= 0) {
        alert("Please enter valid transaction details.");
        return;
    }

    const transaction = {
        id: Date.now().toString(),
        description,
        amount,
        type,
        date: new Date().toLocaleDateString("en-IN")
    };

    transactions.unshift(transaction);

    saveTransactions();
    renderTransactions();

    transactionForm.reset();
});

// Event delegation - Delete transaction
transactionList.addEventListener("click", (event) => {
    const button = event.target.closest("button");

    if (!button || button.dataset.action !== "delete") {
        return;
    }

    const transactionElement = button.closest("li");
    const id = transactionElement.dataset.id;

    transactions = transactions.filter(
        transaction => transaction.id !== id
    );

    saveTransactions();
    renderTransactions();
});

// Load saved transactions on page load
renderTransactions();
