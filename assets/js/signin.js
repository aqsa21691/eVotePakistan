// =======================================
// eVotePakistan Sign In JavaScript
// =======================================


// ==============================
// Show / Hide Password
// ==============================

const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function () {

    if(password.type === "password"){

        password.type = "text";

        this.classList.remove("fa-eye");
        this.classList.add("fa-eye-slash");

    }
    else{

        password.type = "password";

        this.classList.remove("fa-eye-slash");
        this.classList.add("fa-eye");

    }

});


// ==============================
// CNIC Auto Formatting
// ==============================

const cnic = document.getElementById("cnic");

cnic.addEventListener("input", function(){

    let value = this.value.replace(/\D/g,'');

    if(value.length > 13)
        value = value.substring(0,13);

    let formatted = "";

    if(value.length > 0)
        formatted = value.substring(0,5);

    if(value.length >= 6)
        formatted += "-" + value.substring(5,12);

    if(value.length >= 13)
        formatted += "-" + value.substring(12,13);

    this.value = formatted;

});


// ==============================
// Form Validation
// ==============================

document.getElementById("loginForm").addEventListener("submit",function(e){

    const cnicPattern = /^\d{5}-\d{7}-\d$/;

    if(!cnicPattern.test(cnic.value)){

        e.preventDefault();

        alert("Please enter CNIC in format 00000-0000000-0");

        return;

    }

    if(password.value.trim() === ""){

        e.preventDefault();

        alert("Please enter your password.");

        return;

    }

});