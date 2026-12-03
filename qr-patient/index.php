<?php
require_once __DIR__ . '/traitement.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fiche du patient</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        h1 {
            color: #236b62;
        }

        .information {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .label {
            font-weight: bold;
            color: #64748b;
        }

        .erreur {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 10px;
        }

        .id {
            display: inline-block;
            padding: 7px 12px;
            color: #236b62;
            background: #e6f4f1;
            border-radius: 20px;
        }
    </style>
</head>

<body>

<?php if ($erreur): ?>

    <div class="erreur">
        <h2>Impossible d'afficher la fiche</h2>
        <p><?= afficher($erreur) ?></p>
    </div>

<?php elseif ($patient): ?>

    <div class="container">

        <h1>Fiche du patient</h1>

        <span class="id">
            Patient N° <?= afficher($patient['id']) ?>
        </span>

        <div class="information">
            <span class="label">Nom</span>
            <span><?= afficher($patient['nom'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Prénom</span>
            <span><?= afficher($patient['prenom'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Sexe</span>
            <span><?= afficher($patient['sexe'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Date de naissance</span>
            <span>
                <?= afficher(formaterDate($patient['dateNaissance'] ?? null)) ?>
            </span>
        </div>

        <div class="information">
            <span class="label">Téléphone</span>
            <span><?= afficher($patient['telephone'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Adresse</span>
            <span><?= afficher($patient['adresse'] ?? null) ?></span>
        </div>

    </div>

<?php endif; ?>

</body>
</html>
