<?php
session_start();
require_once "includes/config.php";

if (!isset($_SESSION['loggedin'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$district = $_POST['district'];
$mna = $_POST['mna'];
$mpa = $_POST['mpa'];

// Check if already voted
$check = $conn->prepare("SELECT vote_status FROM users WHERE id=?");
$check->execute([$user_id]);
$user = $check->fetch(PDO::FETCH_ASSOC);

if ($user['vote_status'] == "Casted") {
    die("You have already cast your vote.");
}

try {

    $conn->beginTransaction();

    // Save Vote
    $insert = $conn->prepare("
        INSERT INTO votes(user_id, district_id, mna_id, mpa_id)
        VALUES(?,?,?,?)
    ");

    $insert->execute([
        $user_id,
        $district,
        $mna,
        $mpa
    ]);

    // Update user status
    $update = $conn->prepare("
        UPDATE users
        SET vote_status='Casted'
        WHERE id=?
    ");

    $update->execute([$user_id]);

    $conn->commit();

    header("Location: dashboard.php");
    exit();

} catch (Exception $e) {

    $conn->rollBack();

    die("Voting failed: " . $e->getMessage());
}
?>