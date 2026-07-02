<?php

session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../signin.php");
    exit();
}

// ============================
// Get Form Data
// ============================

$cnic = trim($_POST['cnic']);
$password = $_POST['password'];

// ============================
// Validation
// ============================

if (empty($cnic) || empty($password)) {

    $_SESSION['error'] = "Please enter CNIC and Password.";

    header("Location: ../signin.php");

    exit();

}

// ============================
// Find User
// ============================

$stmt = $conn->prepare("SELECT * FROM users WHERE cnic = ?");

$stmt->execute([$cnic]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {

    $_SESSION['error'] = "Invalid CNIC or Password.";

    header("Location: ../signin.php");

    exit();

}

// ============================
// Verify Password
// ============================

if (!password_verify($password, $user['password'])) {

    $_SESSION['error'] = "Invalid CNIC or Password.";

    header("Location: ../signin.php");

    exit();

}

// ============================
// Create Session
// ============================

session_regenerate_id(true);

$_SESSION['loggedin'] = true;

$_SESSION['user_id'] = $user['id'];

$_SESSION['fullname'] = $user['full_name'];

$_SESSION['cnic'] = $user['cnic'];

$_SESSION['vote_status'] = $user['vote_status'];

// ============================
// Redirect
// ============================

header("Location: ../dashboard.php");

exit();

?>