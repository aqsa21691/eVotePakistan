// ======================================
// eVotePakistan - Signup JavaScript
// ======================================


// ------------------------------
// Password Show / Hide
// ------------------------------

const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function () {

    if (password.type === "password") {

        password.type = "text";
        this.classList.remove("fa-eye");
        this.classList.add("fa-eye-slash");

    } else {

        password.type = "password";
        this.classList.remove("fa-eye-slash");
        this.classList.add("fa-eye");

    }

});


// ------------------------------
// Password Rules
// ------------------------------

const rules = document.getElementById("passwordRules");

const lengthRule = document.getElementById("length");
const letterRule = document.getElementById("letter");
const numberRule = document.getElementById("number");
const specialRule = document.getElementById("special");

password.addEventListener("focus", function () {

    rules.style.display = "block";

});

password.addEventListener("blur", function () {

    if (password.value.length == 0)
        rules.style.display = "none";

});

password.addEventListener("keyup", function () {

    let value = password.value;

    // Length

    if (value.length >= 6) {

        lengthRule.className = "valid";
        lengthRule.innerHTML = "✔ At least 6 characters";

    } else {

        lengthRule.className = "invalid";
        lengthRule.innerHTML = "✖ At least 6 characters";

    }

    // Letter

    if (/[A-Za-z]/.test(value)) {

        letterRule.className = "valid";
        letterRule.innerHTML = "✔ One letter";

    } else {

        letterRule.className = "invalid";
        letterRule.innerHTML = "✖ One letter";

    }

    // Number

    if (/\d/.test(value)) {

        numberRule.className = "valid";
        numberRule.innerHTML = "✔ One number";

    } else {

        numberRule.className = "invalid";
        numberRule.innerHTML = "✖ One number";

    }

    // Special Character

    if (/[^A-Za-z0-9]/.test(value)) {

        specialRule.className = "valid";
        specialRule.innerHTML = "✔ One special character";

    } else {

        specialRule.className = "invalid";
        specialRule.innerHTML = "✖ One special character";

    }

});


// ------------------------------
// CNIC Auto Formatting
// ------------------------------

const cnic = document.getElementById("cnic");

cnic.addEventListener("input", function () {

    let value = this.value.replace(/\D/g, "");

    if (value.length > 13)
        value = value.substring(0, 13);

    let formatted = "";

    if (value.length > 0)
        formatted = value.substring(0, 5);

    if (value.length >= 6)
        formatted += "-" + value.substring(5, 12);

    if (value.length >= 13)
        formatted += "-" + value.substring(12, 13);

    this.value = formatted;

});


// ------------------------------
// CAPTCHA
// ------------------------------

const captchaBox = document.getElementById("captcha");
const refresh = document.getElementById("refreshCaptcha");

let currentCaptcha = "";

function generateCaptcha() {

    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

    currentCaptcha = "";

    for (let i = 0; i < 6; i++) {

        currentCaptcha += chars.charAt(
            Math.floor(Math.random() * chars.length)
        );

    }

    captchaBox.innerHTML = currentCaptcha;

}

generateCaptcha();

refresh.addEventListener("click", generateCaptcha);


// ------------------------------
// Form Validation
// ------------------------------

document.getElementById("signupForm").addEventListener("submit", function (e) {

    const captchaInput = document.getElementById("captchaInput").value;

    const cnicPattern = /^\d{5}-\d{7}-\d$/;

    const passPattern =
        /^(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z0-9]).{6,}$/;

    if (!cnicPattern.test(cnic.value)) {

        e.preventDefault();

        alert("Invalid CNIC Format.");

        return;

    }

    if (!passPattern.test(password.value)) {

        e.preventDefault();

        alert("Password does not satisfy all requirements.");

        return;

    }

    if (captchaInput !== currentCaptcha) {

        e.preventDefault();

        alert("Incorrect Captcha.");

        generateCaptcha();

        document.getElementById("captchaInput").value = "";

        return;

    }

});