<?php

session_start();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $cnic = trim($_POST['cnic']);
    $age = trim($_POST['age']);
    $password = $_POST['password'];

    // Full Name Validation
    if (empty($fullname)) {
        $_SESSION['error'] = "Full Name is required.";
        header("Location: ../signup.php");
        exit();
    }

    // CNIC Validation
    if (!preg_match("/^\d{5}-\d{7}-\d$/", $cnic)) {
        $_SESSION['error'] = "Invalid CNIC format.";
        header("Location: ../signup.php");
        exit();
    }

    // Age Validation
    if ($age < 18) {
        $_SESSION['error'] = "You must be 18 years or older.";
        header("Location: ../signup.php");
        exit();
    }

    // Password Validation
    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&^()_+\-=\[\]{};':\"\\\\|,.<>\/?]).{6,}$/", $password)) {
        $_SESSION['error'] = "Password does not meet the required format.";
        header("Location: ../signup.php");
        exit();
    }

    // Check Duplicate CNIC
    $check = $conn->prepare("SELECT id FROM users WHERE cnic=?");
    $check->execute([$cnic]);

    if ($check->rowCount() > 0) {
        $_SESSION['error'] = "CNIC already registered.";
        header("Location: ../signup.php");
        exit();
    }

    // Hash Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    $insert = $conn->prepare("INSERT INTO users(full_name, cnic, password, age) VALUES(?,?,?,?)");

    if ($insert->execute([$fullname, $cnic, $hashedPassword, $age])) {

        $_SESSION['success'] = "Registration Successful. Please Sign In.";

        header("Location: ../signin.php");
        exit();

    } else {

        $_SESSION['error'] = "Registration Failed.";

        header("Location: ../signup.php");
        exit();

    }

} else {

    header("Location: ../signup.php");
    exit();

}

?>