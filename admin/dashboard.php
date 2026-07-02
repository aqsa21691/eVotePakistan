<?php
session_start();
require_once "includes/admin_config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Statistics
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();

$totalVotes = $conn->query("SELECT COUNT(*) FROM votes")->fetchColumn();

$totalDistricts = $conn->query("SELECT COUNT(*) FROM districts")->fetchColumn();

$totalMNA = $conn->query("SELECT COUNT(*) FROM mna_candidates")->fetchColumn();

$totalMPA = $conn->query("SELECT COUNT(*) FROM mpa_candidates")->fetchColumn();

// Recent Votes
$recentVotes = $conn->query("
SELECT
users.full_name,
users.cnic,
votes.vote_time

FROM votes

INNER JOIN users
ON users.id = votes.user_id

ORDER BY vote_time DESC

LIMIT 10
");

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<nav>

<div class="logo">

<div class="flag">🇵🇰</div>

<h2>eVotePakistan Admin</h2>

</div>

<div class="menu">

<a href="dashboard.php">Dashboard</a>

<a href="results.php">Results</a>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</nav>

<div class="container">

<div class="cards">

<div class="card">

<i class="fa-solid fa-users"></i>

<h3>Total Voters</h3>

<h1><?= $totalUsers ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-check"></i>

<h3>Votes Cast</h3>

<h1><?= $totalVotes ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-location-dot"></i>

<h3>Districts</h3>

<h1><?= $totalDistricts ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-user"></i>

<h3>MNA Candidates</h3>

<h1><?= $totalMNA ?></h1>

</div>

<div class="card">

<i class="fa-solid fa-user-group"></i>

<h3>MPA Candidates</h3>

<h1><?= $totalMPA ?></h1>

</div>

</div>

<h2>Voting Overview</h2>

<div class="chartBox">

<canvas id="voteChart"></canvas>

</div>

<h2>Recent Votes</h2>

<table>

<tr>

<th>Voter</th>

<th>CNIC</th>

<th>Vote Time</th>

</tr>

<?php while($row=$recentVotes->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['cnic']) ?></td>

<td><?= htmlspecialchars($row['vote_time']) ?></td>

</tr>

<?php } ?>

</table>

</div>

<script>

new Chart(document.getElementById("voteChart"),{

type:'doughnut',

data:{

labels:['Votes Cast','Remaining'],

datasets:[{

data:[

<?= $totalVotes ?>,

<?= $totalUsers-$totalVotes ?>

]

}]

}

});

</script>

</body>

</html>