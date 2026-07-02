<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>eVotePakistan | Sign Up</title>

    <link rel="stylesheet" href="assets/css/signup.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>
<form action="includes/register.php" method="POST" id="signupForm">
<!-- ================= NAVBAR ================= -->

<nav>

    <div class="logo">

        <div class="flag">
            🇵🇰
        </div>

        <h2>eVotePakistan</h2>

    </div>

</nav>

<!-- ================= SIGNUP CARD ================= -->

<div class="container">

    <div class="signup-card">

        <h1>Create Account</h1>

        <p class="subtitle">
            Register yourself to cast your vote securely.
        </p>

        <?php

        if(isset($_SESSION['success']))
        {
            echo "<div class='success'>".$_SESSION['success']."</div>";
            unset($_SESSION['success']);
        }

        if(isset($_SESSION['error']))
        {
            echo "<div class='error'>".$_SESSION['error']."</div>";
            unset($_SESSION['error']);
        }

        ?>

        <form
        action="includes/register.php"
        method="POST"
        id="signupForm">

        <!-- Full Name -->

        <div class="input-group">

            <label>Full Name</label>

            <div class="input-box">

                <i class="fa-solid fa-user"></i>

                <input
                type="text"
                name="fullname"
                placeholder="Enter Full Name"
                required>

            </div>

        </div>

        <!-- CNIC -->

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

        <!-- Age -->

        <div class="input-group">

            <label>Age</label>

            <div class="input-box">

                <i class="fa-solid fa-calendar"></i>

                <input
                type="number"
                name="age"
                min="18"
                max="120"
                required>

            </div>

        </div>

        <!-- Password -->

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
                class="fa-solid fa-eye togglePassword"
                id="togglePassword"></i>

            </div>

            <div
            class="password-rules"
            id="passwordRules">

                <p id="length" class="invalid">
                    ✖ At least 6 characters
                </p>

                <p id="letter" class="invalid">
                    ✖ One letter
                </p>

                <p id="number" class="invalid">
                    ✖ One number
                </p>

                <p id="special" class="invalid">
                    ✖ One special character
                </p>

            </div>

        </div>

        <!-- Captcha -->

        <div class="input-group">

            <label>Captcha</label>

            <div class="captcha-container">

                <span id="captcha"></span>

                <button
                type="button"
                id="refreshCaptcha">

                <i class="fa-solid fa-rotate"></i>

                </button>

            </div>

            <input
            type="text"
            id="captchaInput"
            placeholder="Enter Captcha"
            required>

        </div>

        <!-- Button -->

        <button
        type="submit"
        class="signup-btn">

        Sign Up

        </button>

        </form>

        <div class="bottom">

            Already have an account?

            <a href="signin.php">

            Sign In

            </a>

        </div>

    </div>

</div>

<script src="assets/js/signup.js"></script>

</body>

</html>