const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const email = document.getElementById("email");
const emailMessage = document.getElementById("emailMessage");

document.getElementById("showBoth").addEventListener("change", function () {
    password.type = this.checked ? "text" : "password";
    confirmPassword.type = password.type;
});

function checkPasswords() {
    confirmPassword.setCustomValidity(
        confirmPassword.value && confirmPassword.value !== password.value
            ? "Passwords do not match." : ""
    );
}

password.addEventListener("input", checkPasswords);
confirmPassword.addEventListener("input", checkPasswords);
email.addEventListener("input", function () {
    emailMessage.textContent = "";
});

email.addEventListener("blur", function () {
    const value = email.value.trim();
    if (!value || !email.validity.valid) {
        return;
    }

    const request = new XMLHttpRequest();
    request.open("GET", "../Controller/check_email.php?email=" + encodeURIComponent(value), true);
    request.onload = function () {
        if (email.value.trim() !== value) {
            return;
        }

        if (request.status === 200) {
            const data = JSON.parse(request.responseText);
            emailMessage.textContent = data.exists ? "Email already registered." : "Email is available.";
        } else {
            emailMessage.textContent = "Could not check the email.";
        }
    };
    request.onerror = function () {
        if (email.value.trim() === value) {
            emailMessage.textContent = "Could not check the email.";
        }
    };
    request.send();
});
