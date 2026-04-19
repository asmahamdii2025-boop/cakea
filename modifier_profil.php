<?php
session_start();
if (!isset($_SESSION['NomC'])) {
    header('Location: login.php');
    exit();
}
include 'connexion.php';

$success = '';
$error = '';

// Récupérer les infos actuelles du client
$stmt = $pdo->prepare("SELECT * FROM client WHERE EmailC = ?");
$stmt->execute([$_SESSION['EmailC']]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['modifier'])) {
    $nouveauNom = $_POST['NomC'];
    $nouveauEmail = $_POST['EmailC'];
    $nouveauPass = $_POST['PassC'];

    $req = $pdo->prepare("UPDATE client SET NomC=?, EmailC=?, PassC=? WHERE EmailC=?");
    $res = $req->execute([$nouveauNom, $nouveauEmail, $nouveauPass, $_SESSION['EmailC']]);

    if ($res) {
        // Mettre à jour la session
        $_SESSION['NomC'] = $nouveauNom;
        $_SESSION['EmailC'] = $nouveauEmail;
        $success = "Profil modifié avec succès !";
    } else {
        $error = "Erreur lors de la modification.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <?php include("navB.php"); ?>

    <h1 class="mb-4">Modifier mon Profil</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="NomC" class="form-control" value="<?= htmlspecialchars($client['NomC']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="EmailC" class="form-control" value="<?= htmlspecialchars($client['EmailC']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="PassC" class="form-control" placeholder="Laisser vide pour ne pas changer">
        </div>
        <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
        <a href="client_dashboard.php" class="btn btn-secondary">Retour</a>
    </form>
</body>
</html>