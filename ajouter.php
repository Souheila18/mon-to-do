<?php
require_once 'connexion.php';

$erreurs = [];
$success = false;

$titre = '';
$description = '';
$priorite = 1;
$date_echeance = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = intval($_POST['priorite'] ?? 1);
    $date_echeance = $_POST['date_echeance'] ?? '';

    // Validation
    if($titre === '') {
        $erreurs[] = "Le titre est obligatoire.";
    }

    if(empty($erreurs)) {

        $stmt = $pdo->prepare("
            INSERT INTO taches (titre, description, priorite, date_echeance)
            VALUES (:titre, :description, :priorite, :date_echeance)
        ");

        $stmt->execute([
            'titre' => $titre,
            'description' => $description,
            'priorite' => $priorite,
            'date_echeance' => $date_echeance
        ]);

        $success = true;

        // reset champs après succès
        $titre = '';
        $description = '';
        $priorite = 1;
        $date_echeance = '';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter une tâche</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    padding: 40px;
}

form {
    background: white;
    max-width: 500px;
    margin: auto;
    padding: 30px;
    border-radius: 10px;
}

input,
textarea,
select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button {
    background: black;
    color: white;
    padding: 12px;
    border: none;
    width: 100%;
    border-radius: 6px;
    cursor: pointer;
}

.success {
    background: #d4edda;
    padding: 10px;
    margin-bottom: 15px;
}

.error {
    background: #f8d7da;
    padding: 10px;
    margin-bottom: 10px;
}

a {
    display: block;
    text-align: center;
    margin-top: 20px;
}
</style>

</head>
<body>

<form method="POST">

<h1>➕ Ajouter une tâche</h1>

<?php if($success): ?>
    <div class="success">
        ✔ Tâche ajoutée avec succès !
    </div>
<?php endif; ?>

<?php foreach($erreurs as $erreur): ?>
    <div class="error">
        <?= htmlspecialchars($erreur) ?>
    </div>
<?php endforeach; ?>

<input type="text" name="titre" placeholder="Titre" value="<?= htmlspecialchars($titre) ?>">

<textarea name="description" placeholder="Description"><?= htmlspecialchars($description) ?></textarea>

<select name="priorite">
    <option value="1" <?= $priorite == 1 ? 'selected' : '' ?>>1 - Faible</option>
    <option value="2" <?= $priorite == 2 ? 'selected' : '' ?>>2</option>
    <option value="3" <?= $priorite == 3 ? 'selected' : '' ?>>3 - Moyenne</option>
    <option value="4" <?= $priorite == 4 ? 'selected' : '' ?>>4</option>
    <option value="5" <?= $priorite == 5 ? 'selected' : '' ?>>5 - Haute</option>
</select>

<input type="date" name="date_echeance" value="<?= htmlspecialchars($date_echeance) ?>">

<button type="submit">Ajouter</button>

<a href="index.php">← Retour au tableau</a>

</form>

</body>
</html>