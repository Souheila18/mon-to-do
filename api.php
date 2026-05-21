<?php

header('Content-Type: application/json');
require_once 'connexion.php';

$sql = "SELECT * FROM taches";
$params = [];
$conditions = [];

// FILTRE : statut
if (!empty($_GET['statut'])) {
    $conditions[] = "statut = :statut";
    $params['statut'] = $_GET['statut'];
}

// FILTRE : priorité haute
if (!empty($_GET['priorite']) && $_GET['priorite'] === 'haute') {
    $conditions[] = "priorite >= 4";
}

// WHERE dynamique
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

// TRI
$sql .= " ORDER BY priorite DESC, date_echeance ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($taches, JSON_PRETTY_PRINT);
?>