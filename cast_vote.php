<?php
session_start();
require_once "includes/config.php";

if (!isset($_SESSION['loggedin'])) {
    header("Location: signin.php");
    exit();
}

// Prevent double voting
$stmt = $conn->prepare("SELECT vote_status FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['vote_status'] == "Casted") {
    header("Location: dashboard.php");
    exit();
}

// Fetch Districts
$districts = $conn->query("SELECT * FROM districts ORDER BY district_name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cast Vote | eVotePakistan</title>

<link rel="stylesheet" href="assets/css/cast_vote.css">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</head>

<body>

<nav>

<div class="logo">

<div class="flag">🇵🇰</div>

<h2>eVotePakistan</h2>

</div>

<a href="dashboard.php" class="backBtn">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

</nav>

<div class="container">

<div class="card">

<h1>Cast Your Vote</h1>

<p>Select your district to view candidates.</p>

<form action="submit_vote.php" method="POST">

<label>Select District</label>

<select id="district" name="district" required>

<option value="">Choose District</option>

<?php

foreach($districts as $district)
{

?>

<option value="<?php echo $district['district_id']; ?>">

<?php echo htmlspecialchars($district['district_name']); ?>

</option>

<?php

}

?>

</select>

<div id="candidateSection" style="display:none;">

<h2>MNA Candidates</h2>

<div id="mnaContainer">

</div>

<h2>MPA Candidates</h2>

<div id="mpaContainer">

</div>

<button
type="submit"
class="submitBtn">

Submit Vote

</button>

</div>

</form>

</div>

</div>

<script>

document.getElementById("district").addEventListener("change",function(){

let district=this.value;

if(district=="")
{
document.getElementById("candidateSection").style.display="none";
return;
}

fetch("load_candidates.php?district="+district)

.then(response=>response.json())

.then(data=>{

let mnaHTML="";

data.mna.forEach(function(candidate){

mnaHTML+=`

<div class="candidateCard">

<label>

<input type="radio"
name="mna"
value="${candidate.id}"
required>

<div>

<h3>${candidate.candidate_name}</h3>

<p>${candidate.party_name}</p>

</div>

</label>

</div>

`;

});

document.getElementById("mnaContainer").innerHTML=mnaHTML;

let mpaHTML="";

data.mpa.forEach(function(candidate){

mpaHTML+=`

<div class="candidateCard">

<label>

<input
type="radio"
name="mpa"
value="${candidate.id}"
required>

<div>

<h3>${candidate.candidate_name}</h3>

<p>${candidate.party_name}</p>

</div>

</label>

</div>

`;

});

document.getElementById("mpaContainer").innerHTML=mpaHTML;

document.getElementById("candidateSection").style.display="block";

});

});

</script>
<script src="assets/js/vote.js"></script>

</body>
</html>