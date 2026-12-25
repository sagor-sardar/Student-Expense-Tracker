function validateForm() {
    let name = document.getElementById("StudentName").value.trim();
    let id = document.getElementById("StudentID").value.trim();
    let username = document.getElementById("StudentUsername").value.trim();
    let email = document.getElementById("StudentEmail").value.trim();
    let password = document.getElementById("StudentPassword").value;
    let gender = document.querySelector('input[name="StudentGender"]:checked');
    let errors = [];
    if (name === "") errors.push("Name is required.");
    if (!/^[A-Za-z0-9-]{1,50}$/.test(id)) errors.push("Enter a valid student ID.");
    if (!/^[A-Za-z0-9_]{3,50}$/.test(username)) errors.push("Invalid username.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Invalid email.");
    if (password.length < 6) errors.push("Use at least 6 password characters.");
    if (!gender) errors.push("Select a gender.");
    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// A reusable AJAX GET request that expects JSON.
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}

function checkAvailability(inputId, messageId, field) {
    let input = document.getElementById(inputId);
    if (!input) return;
    let message = document.getElementById(messageId);
    let requestNumber = 0;
    input.addEventListener("input", function () {
        requestNumber++;
        message.textContent = "";
    });
    input.addEventListener("blur", function () {
        let value = input.value.trim();
        let current = ++requestNumber;
        if (value === "") return;
        let url = "../Controller/check_id.php?field=" + field +
            "&value=" + encodeURIComponent(value);
        requestJSON(url, function (data) {
            if (current !== requestNumber) return;
            message.textContent = data.exists ? "Already exists." : "Available.";
        }, function () {
            if (current === requestNumber) message.textContent = "Could not check.";
        });
    });
}
checkAvailability("StudentID", "idMessage", "id");
checkAvailability("StudentUsername", "usernameMessage", "username");

// Live search: show matching students without reloading the dashboard.
let searchBox = document.getElementById("LiveSearch");
if (searchBox) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;
    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/search.php?search=" + encodeURIComponent(value),
                function (students) {
                    if (current !== requestNumber) return;
                    results.textContent = students.length ? "Live matches:" : "No matches.";
                    for (let student of students) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/update.php?id=" + encodeURIComponent(student.id);
                        link.textContent = student.name + " (" + student.id_number + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}

// ---------- Transaction Management ----------
function validAmountText(amount) {
    return /^[0-9]{1,8}(\.[0-9]{1,2})?$/.test(amount) && Number(amount) > 0;
}

function validateTransaction() {
    let category = document.getElementById("Category").value;
    let amount = document.getElementById("Amount").value.trim();
    let date = document.getElementById("Date").value;
    let errors = [];
    if (category === "") errors.push("Select a category.");
    if (!validAmountText(amount)) errors.push("Enter a valid amount.");
    if (date === "") errors.push("Select a date.");
    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// ---------- Budget ----------
function validateBudget() {
    let category = document.getElementById("Category").value;
    let month = document.getElementById("Month").value.trim();
    let amount = document.getElementById("Amount").value.trim();
    let errors = [];
    if (category === "") errors.push("Select a category.");
    if (!/^[0-9]{4}-[0-9]{2}$/.test(month)) errors.push("Select a month.");
    if (!validAmountText(amount)) errors.push("Enter a valid amount.");
    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// Show the remaining budget while adding an expense (AJAX + JSON).
let budgetMessage = document.getElementById("budgetMessage");
if (budgetMessage) {
    let type = document.getElementById("Type");
    let category = document.getElementById("Category");
    let date = document.getElementById("Date");
    let requestNumber = 0;

    function showBudget() {
        let current = ++requestNumber;
        budgetMessage.textContent = "";
        if (type.value !== "expense" || category.value === "" || date.value === "") return;
        let url = "../Controller/budget_check.php?category=" +
            encodeURIComponent(category.value) + "&date=" + encodeURIComponent(date.value);
        requestJSON(url, function (data) {
            if (current !== requestNumber) return;
            if (!data.hasBudget) {
                budgetMessage.textContent = "No budget set for this category and month.";
            } else {
                budgetMessage.textContent = "Remaining budget: Tk " + data.remaining.toFixed(2);
            }
        }, function () {
            // Server or network error.
            if (current === requestNumber) budgetMessage.textContent = "Could not check budget.";
        });
    }

    type.addEventListener("change", showBudget);
    category.addEventListener("change", showBudget);
    date.addEventListener("change", showBudget);
}

// Live search for transactions.
let transactionSearch = document.getElementById("TransactionSearch");
if (transactionSearch) {
    let results = document.getElementById("transactionResults");
    let timer;
    let requestNumber = 0;
    transactionSearch.addEventListener("input", function () {
        let value = transactionSearch.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/transaction_search.php?search=" + encodeURIComponent(value),
                function (rows) {
                    if (current !== requestNumber) return;
                    results.textContent = rows.length ? "Live matches:" : "No matches.";
                    for (let row of rows) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/transaction_edit.php?id=" + encodeURIComponent(row.id);
                        link.textContent = row.trans_date + " - " + row.category + " - Tk " + row.amount;
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}
