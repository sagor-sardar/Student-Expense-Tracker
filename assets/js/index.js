
document.addEventListener("DOMContentLoaded", function () {
// 1. DASHBOARD API AND AJAX

function formatMoney(value) {

    return "৳ " + Number(value).toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

let pendingRequest = null;

function loadDashboardData() {

    if (pendingRequest) {
        pendingRequest.abort();
    }

    const xhr = new XMLHttpRequest();

    pendingRequest = xhr;

    xhr.open(
        "GET",
        "Controller/dashboardAPI.php",
        true
    );

    xhr.responseType = "json";

    xhr.timeout = 10000;

    xhr.onload = function () {

        const data = xhr.response;

        if (xhr.status === 401 || xhr.status === 403) {

            clearDashboardData("Login to see your balance.");
            return;

        }

        if (xhr.status !== 200 ||
            !data ||
            data.currentBalance == null) {

            clearDashboardData("Could not load balance.");
            return;

        }

        // TOTAL INCOME

        document.getElementById("incomeAmount").textContent =
            formatMoney(data.totalIncome);

        // TOTAL EXPENSE

        document.getElementById("expenseAmount").textContent =
            formatMoney(data.totalExpense);

        // CURRENT BALANCE

        document.getElementById("balanceAmount").textContent =
            formatMoney(data.currentBalance);

        // MONTHLY BUDGET

        const budget = Number(data.monthlyBudget);

        const spent = Number(data.monthlyExpense);

        let percentage = 0;

        if (budget > 0) {

            percentage = Math.round(
                (spent / budget) * 100
            );

        }

        document.getElementById("budgetPercentage").textContent =
            budget > 0 ? percentage + "% Used" : "No budget set";

        document.getElementById("budgetFill").style.width =
            Math.min(percentage, 100) + "%";

        document.getElementById("budgetText").textContent =
            formatMoney(spent) + " spent" +
            (budget > 0
                ? " from " + formatMoney(budget)
                : " this month");

    };

    xhr.onerror = xhr.ontimeout = function () {

        clearDashboardData("Connection error.");

    };

    xhr.send();

}


// 2. CLEAR DATA WHEN NOT LOGGED IN

function clearDashboardData(message) {

    document.getElementById("incomeAmount").textContent = "—";

    document.getElementById("expenseAmount").textContent = "—";

    document.getElementById("balanceAmount").textContent = "—";

    document.getElementById("budgetPercentage").textContent = "—";

    document.getElementById("budgetFill").style.width = "0%";

    document.getElementById("budgetText").textContent = message;

}


// 3. AUTOMATIC DATA UPDATE

if ("BroadcastChannel" in window) {

    const channel = new BroadcastChannel("student-expenses");

    channel.onmessage = loadDashboardData;

}

window.addEventListener("pageshow", loadDashboardData);

window.addEventListener("focus", loadDashboardData);

document.addEventListener("visibilitychange", function () {

    if (!document.hidden) {

        loadDashboardData();

    }

});


    // 4. SCROLL REVEAL ANIMATION

    const featuresSection = document.getElementById("features");
    const stepsSection = document.getElementById("how-it-works");

    const revealElements = [
        featuresSection,
        stepsSection
    ];

    revealElements.forEach(function (element) {

        if (element) {

            element.style.opacity = "0";
            element.style.transform = "translateY(25px)";
            element.style.transition = "all 0.7s ease";

        }
    });

    const revealObserver = new IntersectionObserver(

        function (entries, observer) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";

                    observer.unobserve(entry.target);
                }
            });
        },

        {
            threshold: 0.15
        }
    );

    revealElements.forEach(function (element) {

        if (element) {
            revealObserver.observe(element);
        }
    });


    // 5. BACK TO TOP BUTTON

    const topButton = document.createElement("button");

    topButton.textContent = "↑";
    topButton.title = "Back to Top";

    topButton.style.position = "fixed";
    topButton.style.right = "25px";
    topButton.style.bottom = "25px";
    topButton.style.width = "45px";
    topButton.style.height = "45px";
    topButton.style.border = "none";
    topButton.style.borderRadius = "50%";
    topButton.style.background = "#0866f5";
    topButton.style.color = "white";
    topButton.style.fontSize = "25px";
    topButton.style.cursor = "pointer";
    topButton.style.boxShadow = "0 5px 15px rgba(0,0,0,0.2)";
    topButton.style.display = "none";
    topButton.style.zIndex = "999";

    document.body.appendChild(topButton);

    window.addEventListener("scroll", function () {

        if (window.scrollY > 300) {

            topButton.style.display = "block";

        } else {

            topButton.style.display = "none";
        }
    });

    topButton.addEventListener("click", function () {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });


    // 6. DYNAMIC COPYRIGHT YEAR

    const footerYear = document.getElementById("footerYear");

    if (footerYear) {

        footerYear.innerHTML =
            "Copyright &copy; " +
            new Date().getFullYear() +
            " Student Expense Tracker. All rights reserved.";
    }
            // 7. ADMIN LOGIN VALIDATION

    const adminLoginBtn = document.getElementById("adminLoginBtn");
    const adminLoginModal = document.getElementById("adminLoginModal");
    const closeAdminLogin = document.getElementById("closeAdminLogin");
    const adminLoginForm = document.getElementById("adminLoginForm");

    if (adminLoginBtn) {

        adminLoginBtn.addEventListener("click", function () {

            adminLoginModal.style.display = "flex";

        });
    }

    if (closeAdminLogin) {

        closeAdminLogin.addEventListener("click", function () {

            adminLoginModal.style.display = "none";

        });
    }

           // 8. ADMIN LOGIN VALIDATION

    if (adminLoginForm) {

        adminLoginForm.addEventListener("submit", function (event) {

            const email =
                document.getElementById("adminEmail").value.trim();

            const password =
                document.getElementById("adminPassword").value;

            const error =
                document.getElementById("adminLoginError");

            error.textContent = "";

            // EMAIL VALIDATION

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email === "") {

                event.preventDefault();

                error.textContent = "Email is required.";

                return;

            }

            if (!emailPattern.test(email)) {

                event.preventDefault();

                error.textContent = "Invalid email address.";

                return;

            }

            // PASSWORD VALIDATION

            if (password.trim() === "") {

                event.preventDefault();

                error.textContent = "Password is required.";

                return;

            }

        });

    }

});