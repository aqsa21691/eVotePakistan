<?php
session_start();

if(isset($_SESSION['admin']))
{
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | eVotePakistan</title>

<link rel="stylesheet" href="../assets/css/signin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">

<div class="flag">

PK

</div>

<h2>eVotePakistan</h2>

</div>

</nav>

<!-- ================= LOGIN CARD ================= -->

<div class="container">

<div class="login-card">

<h1>Admin Sign In</h1>

<p class="subtitle">

Login to access the Admin Portal.

</p>

<form action="includes/admin_auth.php" method="POST">

<div class="input-group">

<label>CNIC</label>

<div class="input-box">

<i class="fa-solid fa-id-card"></i>

<input
type="text"
id="cnic"
name="cnic"
placeholder="35202-1234567-1"
maxlength="15"
required>

</div>

</div>

<div class="input-group">

<label>Password</label>

<div class="input-box">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password"
name="password"
placeholder="Enter Password"
required>

<i
class="fa-solid fa-eye"
id="togglePassword">

</i>

</div>

</div>

<button
type="submit"
class="login-btn">

Sign In

</button>

</form>

</div>

</div>

<script>

// ===============================
// CNIC Auto Formatting
// ===============================

const cnic=document.getElementById("cnic");

cnic.addEventListener("input",function(){

let value=this.value.replace(/\D/g,'');

if(value.length>13)
value=value.substring(0,13);

let formatted='';

if(value.length>0)
formatted=value.substring(0,5);

if(value.length>=6)
formatted+='-'+value.substring(5,12);

if(value.length>=13)
formatted+='-'+value.substring(12,13);

this.value=formatted;

});

// ===============================
// Password Show Hide
// ===============================

const password=document.getElementById("password");

const toggle=document.getElementById("togglePassword");

toggle.addEventListener("click",function(){

if(password.type==="password")
{

password.type="text";

this.classList.remove("fa-eye");

this.classList.add("fa-eye-slash");

}
else
{

password.type="password";

this.classList.remove("fa-eye-slash");

this.classList.add("fa-eye");

}

});

</script>

</body>

</html>