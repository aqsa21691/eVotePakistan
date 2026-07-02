<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>eVotePakistan | Sign In</title>

<link rel="stylesheet" href="assets/css/signin.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<nav>

<div class="logo">

<div class="flag">
🇵🇰
</div>

<h2>eVotePakistan</h2>

</div>

</nav>

<div class="container">

<div class="login-card">

<h1>Sign In</h1>

<p class="subtitle">

Login to cast your vote securely.

</p>

<?php

if(isset($_SESSION['error']))
{
echo "<div class='error'>".$_SESSION['error']."</div>";
unset($_SESSION['error']);
}

if(isset($_SESSION['success']))
{
echo "<div class='success'>".$_SESSION['success']."</div>";
unset($_SESSION['success']);
}

?>

<form
action="includes/login.php"
method="POST"
id="loginForm">

<div class="input-group">

<label>CNIC</label>

<div class="input-box">

<i class="fa-solid fa-id-card"></i>

<input
type="text"
id="cnic"
name="cnic"
maxlength="15"
placeholder="35202-1234567-1"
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
id="togglePassword"></i>

</div>

</div>

<button
type="submit"
class="login-btn">

Sign In

</button>

</form>

<div class="bottom">

Don't have an account?

<a href="signup.php">

Sign Up

</a>

</div>

</div>

</div>

<script src="assets/js/signin.js"></script>

</body>

</html>