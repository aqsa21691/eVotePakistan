<?php

session_start();

require_once "includes/config.php";

if (!isset($_SESSION['loggedin'])) {
    header("Location: signin.php");
    exit();
}

$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE cnic LIKE ? ORDER BY id ASC");
    $stmt->execute(["%".$search."%"]);

} else {

    $stmt = $conn->prepare("SELECT * FROM users ORDER BY id ASC");
    $stmt->execute();

}

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | eVotePakistan</title>

<link rel="stylesheet" href="assets/css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">

<div class="flag">
🇵🇰
</div>

<h2>eVotePakistan</h2>

</div>

<div class="right-nav">

<form action="" method="GET">

<input
type="text"
name="search"
placeholder="Search by CNIC"
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">

<i class="fa-solid fa-magnifying-glass"></i>

</button>

</form>

<a href="includes/logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

</a>

</div>

</nav>

<!-- ================= CONTENT ================= -->

<div class="container">

<div class="welcome">

<h1>

Welcome,

<?php echo htmlspecialchars($_SESSION['fullname']); ?>

</h1>

<p>

Electronic Voting Management System

</p>

</div>

<div class="table-box">

<table>

<thead>

<tr>

<th>#</th>

<th>CNIC</th>

<th>Full Name</th>

<th>Age</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$sr=1;

foreach($users as $row)
{

?>

<tr>

<td>

<?php echo $sr++; ?>

</td>

<td>

<?php echo htmlspecialchars($row['cnic']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['full_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['age']); ?>

</td>

<td>

<?php

// Logged in user

if($row['id']==$_SESSION['user_id'])
{

if($row['vote_status']=="Not Casted")
{

?>

<a href="cast_vote.php" class="vote-btn">

Cast Vote

</a>

<?php

}
else
{

?>

<button
class="casted"
disabled>

Vote Casted

</button>

<?php

}

}

else
{

?>

<button
class="disabled-btn"
disabled>

Not Allowed

</button>

<?php

}

?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>

</html>