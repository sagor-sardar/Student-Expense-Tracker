const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password");

toggle.addEventListener("click", function () {
    const isHidden = password.type === "password";
    password.type = isHidden ? "text" : "password";
    const label = isHidden ? "Hide password" : "Show password";
    toggle.setAttribute("aria-label", label);
    toggle.title = label;
});
