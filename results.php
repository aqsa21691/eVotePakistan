<?php
session_start();
require_once "includes/config.php";

if (!isset($_SESSION['loggedin'])) {
    header("Location: signin.php");
    exit();
}

// Dashboard Statistics
$totalVoters = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalVotes = $conn->query("SELECT COUNT(*) FROM votes")->fetchColumn();


// ===================== MNA RESULTS =====================

$mnaResult = $conn->query("
SELECT
mna_candidates.candidate_name,
mna_candidates.party_name,
COUNT(votes.mna_id) AS total_votes

FROM votes

INNER JOIN mna_candidates
ON votes.mna_id = mna_candidates.id

GROUP BY votes.mna_id

ORDER BY total_votes DESC
");


// ===================== MPA RESULTS =====================

$mpaResult = $conn->query("
SELECT
mpa_candidates.candidate_name,
mpa_candidates.party_name,
COUNT(votes.mpa_id) AS total_votes

FROM votes

INNER JOIN mpa_candidates
ON votes.mpa_id = mpa_candidates.id

GROUP BY votes.mpa_id

ORDER BY total_votes DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Election Results</title>

<link rel="stylesheet" href="assets/css/results.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<nav>

<div class="logo">

<div class="flag">🇵🇰</div>

<h2>eVotePakistan</h2>

</div>

<a href="dashboard.php">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

</nav>

<div class="container">

<div class="stats">

<div class="box">

<h2>Total Registered Voters</h2>

<h1><?php echo $totalVoters; ?></h1>

</div>

<div class="box">

<h2>Total Votes Cast</h2>

<h1><?php echo $totalVotes; ?></h1>

</div>

</div>

<h2 class="heading">MNA Election Result</h2>

<table>

<tr>

<th>Candidate</th>
<th>Party</th>
<th>Total Votes</th>

</tr>

<?php

$mnaNames=[];
$mnaVotes=[];

while($row=$mnaResult->fetch(PDO::FETCH_ASSOC))
{

$mnaNames[]=$row['candidate_name'];
$mnaVotes[]=$row['total_votes'];

?>

<tr>

<td><?php echo $row['candidate_name']; ?></td>

<td><?php echo $row['party_name']; ?></td>

<td><?php echo $row['total_votes']; ?></td>

</tr>

<?php

}

?>

</table>

<br><br>

<h2 class="heading">MPA Election Result</h2>

<table>

<tr>

<th>Candidate</th>
<th>Party</th>
<th>Total Votes</th>

</tr>

<?php

$mpaNames=[];
$mpaVotes=[];

while($row=$mpaResult->fetch(PDO::FETCH_ASSOC))
{

$mpaNames[]=$row['candidate_name'];
$mpaVotes[]=$row['total_votes'];

?>

<tr>

<td><?php echo $row['candidate_name']; ?></td>

<td><?php echo $row['party_name']; ?></td>

<td><?php echo $row['total_votes']; ?></td>

</tr>

<?php

}

?>

</table>

<br><br>

<div class="chart">

<canvas id="mnaChart"></canvas>

</div>

<br>

<div class="chart">

<canvas id="mpaChart"></canvas>

</div>

</div>

<script>

new Chart(document.getElementById("mnaChart"),{

type:'bar',

data:{

labels:<?=json_encode($mnaNames);?>,

datasets:[{

label:'Votes',

data:<?=json_encode($mnaVotes);?>

}]

}

});

new Chart(document.getElementById("mpaChart"),{

type:'pie',

data:{

labels:<?=json_encode($mpaNames);?>,

datasets:[{

data:<?=json_encode($mpaVotes);?>

}]

}

});

</script>

</body>

</html>