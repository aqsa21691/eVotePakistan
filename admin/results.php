<?php
session_start();
require_once "includes/admin_config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Statistics
$totalVoters = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalVotes = $conn->query("SELECT COUNT(*) FROM votes")->fetchColumn();

// District-wise MNA Winners
$mnaResults = $conn->query("
SELECT
    d.district_name,
    mc.candidate_name,
    mc.party_name,
    COUNT(v.mna_id) AS votes
FROM votes v
INNER JOIN districts d ON v.district_id = d.district_id
INNER JOIN mna_candidates mc ON v.mna_id = mc.id
GROUP BY d.district_id, v.mna_id
ORDER BY d.district_name, votes DESC
");

// District-wise MPA Winners
$mpaResults = $conn->query("
SELECT
    d.district_name,
    pc.candidate_name,
    pc.party_name,
    COUNT(v.mpa_id) AS votes
FROM votes v
INNER JOIN districts d ON v.district_id = d.district_id
INNER JOIN mpa_candidates pc ON v.mpa_id = pc.id
GROUP BY d.district_id, v.mpa_id
ORDER BY d.district_name, votes DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Election Results</title>

<link rel="stylesheet" href="dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<nav>

<div class="logo">

<div class="flag">🇵🇰</div>

<h2>eVotePakistan Admin</h2>

</div>

<div class="menu">

<a href="dashboard.php">Dashboard</a>

<a href="election_results.php">Results</a>

<a href="logout.php">Logout</a>

</div>

</nav>

<div class="container">

<div class="cards">

<div class="card">
<i class="fa-solid fa-users"></i>
<h3>Total Registered Voters</h3>
<h1><?= $totalVoters ?></h1>
</div>

<div class="card">
<i class="fa-solid fa-check-circle"></i>
<h3>Total Votes Cast</h3>
<h1><?= $totalVotes ?></h1>
</div>

</div>

<h2>MNA Results</h2>

<table>

<tr>
<th>District</th>
<th>Candidate</th>
<th>Party</th>
<th>Votes</th>
</tr>

<?php while($row = $mnaResults->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= htmlspecialchars($row['district_name']) ?></td>
<td><?= htmlspecialchars($row['candidate_name']) ?></td>
<td><?= htmlspecialchars($row['party_name']) ?></td>
<td><?= $row['votes'] ?></td>

</tr>

<?php } ?>

</table>

<br><br>

<h2>MPA Results</h2>

<table>

<tr>
<th>District</th>
<th>Candidate</th>
<th>Party</th>
<th>Votes</th>
</tr>

<?php while($row = $mpaResults->fetch(PDO::FETCH_ASSOC)){ ?>

<tr>

<td><?= htmlspecialchars($row['district_name']) ?></td>
<td><?= htmlspecialchars($row['candidate_name']) ?></td>
<td><?= htmlspecialchars($row['party_name']) ?></td>
<td><?= $row['votes'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>