<?php
require_once 'connexion.php';

$stmt = $pdo->query("SELECT * FROM taches ORDER BY priorite DESC, date_echeance ASC");
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

$groupes = [
    'todo' => [],
    'progress' => [],
    'done' => []
];

foreach($taches as $tache) {
    $groupes[$tache['statut']][] = $tache;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon Todo</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    margin: 0;
}

h1 {
    text-align: center;
    padding: 20px;
}

.container {
    display: flex;
    gap: 20px;
    padding: 20px;
}

.column {
    flex: 1;
    background: white;
    padding: 15px;
    border-radius: 10px;
}

.card {
    background: #eee;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
}

a {
    display: inline-block;
    margin-right: 10px;
    text-decoration: none;
    color: blue;
}
</style>

</head>

<body>

<h1>🧠 Gestionnaire de tâches</h1>

<div class="container">

<?php foreach($groupes as $statut => $liste): ?>

    <div class="column">
        <h2><?= ucfirst($statut) ?></h2>

        <?php foreach($liste as $t): ?>

            <div class="card">

                <strong><?= htmlspecialchars($t['titre']) ?></strong>
                <p><?= htmlspecialchars($t['description']) ?></p>

                <small>Priorité : <?= $t['priorite'] ?></small>

                <br><br>

                <?php if($t['statut'] !== 'done'): ?>

                    <?php if($t['statut'] === 'todo'): ?>
                        <a href="traitement.php?action=changer_statut&id=<?= $t['id'] ?>&nouveau=progress">
                            ▶ Démarrer
                        </a>
                    <?php endif; ?>

                    <?php if($t['statut'] === 'progress'): ?>
                        <a href="traitement.php?action=changer_statut&id=<?= $t['id'] ?>&nouveau=done">
                            ✔ Terminer
                        </a>
                    <?php endif; ?>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>