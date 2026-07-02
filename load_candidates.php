<?php
require_once "includes/config.php";

header("Content-Type: application/json");

if (!isset($_GET['district'])) {
    echo json_encode([
        "mna" => [],
        "mpa" => []
    ]);
    exit();
}

$district = intval($_GET['district']);

// Fetch MNA Candidates
$mnaStmt = $conn->prepare("
SELECT id, candidate_name, party_name
FROM mna_candidates
WHERE district_id = ?
ORDER BY candidate_name
");
$mnaStmt->execute([$district]);
$mna = $mnaStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch MPA Candidates
$mpaStmt = $conn->prepare("
SELECT id, candidate_name, party_name
FROM mpa_candidates
WHERE district_id = ?
ORDER BY candidate_name
");
$mpaStmt->execute([$district]);
$mpa = $mpaStmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "mna" => $mna,
    "mpa" => $mpa
]);
?>