<?php
session_start();
if (!isset($_SESSION['NomC'])) {
    header('Location: login.php');
    exit();
}
include 'connexion.php';

$success = '';

if (isset($_POST['commander'])) {
    $nomC = $_SESSION['NomC'];
    $emailC = $_SESSION['EmailC'];
    $nom_cake = $_POST['nom_cake'];
    $quantite = $_POST['quantite'];
    $adresse = $_POST['adresse'];

    $req = $pdo->prepare("INSERT INTO commande (NomC, EmailC, nom_cake, quantite, adresse) VALUES (?, ?, ?, ?, ?)");
    $res = $req->execute([$nomC, $emailC, $nom_cake, $quantite, $adresse]);

    if ($res) {
        $success = "Votre commande a été passée avec succès !";
    }
}

// Récupérer les produits pour le select
$stmt = $pdo->query("SELECT nom, prix FROM cake");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commander</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <?php include("navB.php"); ?>

    <h1 class="mb-4">Passer une Commande</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Votre Nom</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['NomC']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Produit</label>
            <select name="nom_cake" class="form-select" required>
                <?php foreach ($produits as $p): ?>
                    <option value="<?= htmlspecialchars($p['nom']) ?>">
                        <?= htmlspecialchars($p['nom']) ?> — <?= htmlspecialchars($p['prix']) ?> DT
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantité</label>
            <input type="number" name="quantite" class="form-control" min="1" value="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Adresse de livraison</label>
            <input type="text" name="adresse" class="form-control" required>
        </div>
        <button type="submit" name="commander" class="btn btn-primary">Commander</button>
    </form>

    <a href="index.php" class="btn btn-secondary mt-3">Retour aux produits</a>
</body>
</html>