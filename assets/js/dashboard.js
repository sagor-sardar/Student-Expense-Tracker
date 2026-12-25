// STUDENT EXPENSE TRACKER - DASHBOARD JS


document.addEventListener("DOMContentLoaded", function () {
    

    // 1. UPDATE TODAY'S DATE
    const todayElement = document.getElementById("today");

    if (todayElement) {
        const today = new Date();

        todayElement.textContent = "📅 Today: " +
            today.toLocaleDateString("en-US", {
                year: "numeric",
                month: "long",
                day: "numeric"
            });
    }

    // 2. SHOW NOTIFICATION MESSAGE
    function showMessage(message) {

        let toast = document.getElementById("js-toast");

        if (!toast) {
            toast = document.createElement("div");
            toast.id = "js-toast";

            Object.assign(toast.style, {
                position: "fixed",
                right: "25px",
                bottom: "25px",
                background: "#172554",
                color: "#ffffff",
                padding: "13px 20px",
                borderRadius: "10px",
                boxShadow: "0 5px 20px rgba(0,0,0,0.18)",
                zIndex: "9999",
                fontSize: "14px",
                opacity: "0",
                transition: "all 0.3s ease"
            });

            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.style.opacity = "1";

        clearTimeout(window.dashboardToastTimer);

        window.dashboardToastTimer = setTimeout(function () {
            toast.style.opacity = "0";
        }, 2500);
    }
    
        // 3. AJAX AND JSON LIVE SEARCH

    const searchForm = document.getElementById("searchForm");
    const searchInput = document.getElementById("searchInput");
    const transactionBody = document.getElementById("transactionBody");

    let currentRequest = null;

    function searchTransactions() {

        const keyword = searchInput.value.trim();

        if (currentRequest) {
            currentRequest.abort();
        }

        const xhr = new XMLHttpRequest();

        currentRequest = xhr;

        xhr.open(
            "GET",
            "../Controller/search.php?search=" +
            encodeURIComponent(keyword),
            true
        );

        xhr.onload = function () {

            if (xhr.status === 403) {
                showMessage("Please login first.");
                return;
            }

            if (xhr.status !== 200) {
                showMessage("Search request failed.");
                return;
            }

            let data;

            try {
                data = JSON.parse(xhr.responseText);
            } catch (error) {
                showMessage("Invalid server response.");
                return;
            }

            if (!Array.isArray(data)) {
                showMessage("Invalid transaction data.");
                return;
            }

            transactionBody.textContent = "";

            if (data.length === 0) {

                const row = document.createElement("tr");
                const cell = document.createElement("td");

                cell.colSpan = 6;
                cell.textContent = "No transactions found.";

                row.appendChild(cell);
                transactionBody.appendChild(row);

                return;
            }

            data.forEach(function (transaction) {

                const row = document.createElement("tr");

                // Date
                const dateCell = document.createElement("td");

                const date = new Date(
                    transaction.transaction_date + "T00:00:00"
                );

                dateCell.textContent = date.toLocaleDateString(
                    "en-US",
                    {
                        month: "short",
                        day: "2-digit",
                        year: "numeric"
                    }
                );

                // Type
                const typeCell = document.createElement("td");
                const typeTag = document.createElement("b");

                if (transaction.type === "Income") {

                    typeTag.className = "income-tag";
                    typeTag.textContent = "● Income";

                } else {

                    typeTag.className = "expense-tag";
                    typeTag.textContent = "● Expense";

                }

                typeCell.appendChild(typeTag);

                // Category
                const categoryCell = document.createElement("td");

                categoryCell.textContent = transaction.category;

                // Description
                const descriptionCell = document.createElement("td");

                descriptionCell.textContent =
                    transaction.description ?? "";

                // Amount
                const amountCell = document.createElement("td");

                const amount = Number(transaction.amount)
                    .toLocaleString("en-US", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                if (transaction.type === "Income") {

                    amountCell.className = "amount-green";
                    amountCell.textContent = "+৳ " + amount;

                } else {

                    amountCell.className = "amount-red";
                    amountCell.textContent = "-৳ " + amount;

                }

                row.appendChild(dateCell);
                row.appendChild(typeCell);
                row.appendChild(categoryCell);
                row.appendChild(descriptionCell);
                row.appendChild(amountCell);

// ACTION COLUMN

const actionCell = document.createElement("td");

actionCell.className = "expense-actions";

if (transaction.type === "Expense") {

    // EDIT BUTTON

    const editButton = document.createElement("button");

    editButton.type = "button";

    editButton.className = "edit-btn";

    editButton.textContent = "Edit";

    editButton.dataset.expense =
        JSON.stringify(transaction);

    actionCell.appendChild(editButton);


    // DELETE FORM

    const deleteForm = document.createElement("form");

    deleteForm.method = "post";

    deleteForm.action = "../Controller/deleteExpense.php";

    deleteForm.style.display = "inline";


    // CSRF TOKEN

    const csrfInput = document.createElement("input");

    csrfInput.type = "hidden";

    csrfInput.name = "csrf";

    csrfInput.value = document.querySelector(
        '#expenseForm input[name="csrf"]'
    ).value;


    // TRANSACTION ID

    const idInput = document.createElement("input");

    idInput.type = "hidden";

    idInput.name = "id";

    idInput.value = transaction.id;


    // DELETE BUTTON

    const deleteButton = document.createElement("button");

    deleteButton.type = "submit";

    deleteButton.className = "delete-btn";

    deleteButton.textContent = "Delete";


    // DELETE CONFIRMATION

    deleteForm.addEventListener("submit", function (event) {

        if (!confirm("Delete this expense?")) {

            event.preventDefault();

        }

    });

    deleteForm.appendChild(csrfInput);

    deleteForm.appendChild(idInput);

    deleteForm.appendChild(deleteButton);

    actionCell.appendChild(deleteForm);

}

row.appendChild(actionCell);

transactionBody.appendChild(row);
            });

        };

        xhr.onerror = function () {
            showMessage("Server connection failed.");
        };

        xhr.send();
    }

    // 4. SEARCH EVENTS

    if (searchForm && searchInput && transactionBody) {

        searchInput.addEventListener("input", function () {

            searchTransactions();

        });

        searchForm.addEventListener("submit", function (event) {

            event.preventDefault();

            searchTransactions();

        });

    }
    
      
    // 5. NOTIFICATION BELL
    const notificationButton = document.getElementById("notification");

    if (notificationButton) {

        notificationButton.addEventListener("click", function (event) {

            event.preventDefault();

            showMessage("You are all caught up! No new notifications.");

        });
    }


    // 6. QUICK ACTION BUTTONS
    const quickActionLinks = document.getElementsByClassName("action-link");

    Array.from(quickActionLinks).forEach(function (link) {

        link.addEventListener("click", function () {

            const label = link.getElementsByTagName("p")[0];

            if (label) {
                showMessage("Opening " + label.textContent.trim() + "...");
            }

        });
    });


});

// EDIT EXPENSE

document.addEventListener("DOMContentLoaded", function () {

    const expenseForm =
        document.getElementById("expenseForm");

    const cancelButton =
        document.getElementById("cancelEdit");

    if (!expenseForm || !cancelButton) {
        return;
    }

    document.addEventListener("click", function (event) {

        const button = event.target.closest(".edit-btn");

        if (!button) {
            return;
        }

        const expense = JSON.parse(button.dataset.expense);

        document.getElementById("expenseId").value =
            expense.id;

        document.getElementById("expenseAction").value =
            "edit";

        document.getElementById("amount").value =
            expense.amount;

        document.getElementById("category").value =
            expense.category;

        document.getElementById("payment").value =
            expense.payment_method || "";

        document.getElementById("expenseDate").value =
            expense.transaction_date;

        document.getElementById("description").value =
            expense.description || "";

        document.getElementById("expenseSubmit").textContent =
            "Update Expense";

        cancelButton.hidden = false;

        expenseForm.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    });

    // CANCEL EDIT

    cancelButton.addEventListener("click", function () {

        expenseForm.reset();

        document.getElementById("expenseId").value = "";

        document.getElementById("expenseAction").value =
            "add";

        document.getElementById("expenseSubmit").textContent =
            "+ Add Expense";

        cancelButton.hidden = true;

    });

});

// UPDATE INDEX PAGE WHEN DASHBOARD CHANGES

if ("BroadcastChannel" in window) {

    const channel = new BroadcastChannel("student-expenses");

    channel.postMessage("refresh");

    channel.close();

}