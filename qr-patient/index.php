<?php
require_once __DIR__ . '/traitement.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fiche de consultation médicale</title>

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
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
        }

        h1 {
            color: #236b62;
            margin-top: 0;
        }

        h2 {
            color: #236b62;
            margin-top: 30px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 19px;
        }

        h3 {
            color: #334155;
            font-size: 16px;
            margin-top: 20px;
        }

        .id {
            display: inline-block;
            padding: 7px 12px;
            color: #236b62;
            background: #e6f4f1;
            border-radius: 20px;
        }

        .information {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .label {
            font-weight: bold;
            color: #64748b;
        }

        .medicament {
            padding: 18px;
            margin: 15px 0;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .medicament-nom {
            color: #236b62;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .erreur {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 10px;
        }

        .information:last-child {
            border-bottom: none;
        }

        .empty {
            padding: 15px;
            color: #64748b;
            background: #f8fafc;
            border-radius: 10px;
        }

        @media (max-width: 550px) {
            .container {
                padding: 20px;
            }

            .information {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>

<body>

<?php if ($erreur): ?>

    <div class="erreur">
        <h2>Impossible d'afficher la consultation</h2>
        <p><?= afficher($erreur) ?></p>
    </div>

<?php elseif ($consultation && $patient): ?>

    <div class="container">

        <h1>Fiche de consultation</h1>

        <span class="id">
            Consultation N° <?= afficher($consultation['id']) ?>
        </span>

        <!-- INFORMATIONS GENERALES -->

        <h2>Informations générales</h2>

        <div class="information">
            <span class="label">Date de consultation</span>
            <span>
                <?= afficher(formaterDate($consultation['dateConsultation'] ?? null)) ?>
            </span>
        </div>

        <div class="information">
            <span class="label">Médecin</span>
            <span>N° <?= afficher($consultation['idMedecin'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Établissement</span>
            <span>N° <?= afficher($consultation['idEtablissement'] ?? null) ?></span>
        </div>

        <!-- INFORMATIONS PATIENT -->

        <h2>Informations du patient</h2>

        <div class="information">
            <span class="label">Nom</span>
            <span><?= afficher($patient['nom'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Prénom</span>
            <span><?= afficher($patient['prenom'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Téléphone</span>
            <span><?= afficher($patient['telephone'] ?? null) ?></span>
        </div>

        <div class="information">
            <span class="label">Adresse</span>
            <span><?= afficher($patient['adresse'] ?? null) ?></span>
        </div>

        <!-- PARAMETRES MEDICAUX -->

        <h2>Paramètres médicaux</h2>

        <div class="information">
            <span class="label">Température</span>
            <span><?= afficher($consultation['temperature'] ?? null) ?> °C</span>
        </div>

        <div class="information">
            <span class="label">Tension systolique</span>
            <span><?= afficher($consultation['tensionSystolique'] ?? null) ?> mmHg</span>
        </div>

        <div class="information">
            <span class="label">Tension diastolique</span>
            <span><?= afficher($consultation['tensionDiastolique'] ?? null) ?> mmHg</span>
        </div>

        <div class="information">
            <span class="label">Poids</span>
            <span><?= afficher($consultation['poids'] ?? null) ?> kg</span>
        </div>

        <div class="information">
            <span class="label">Pouls</span>
            <span><?= afficher($consultation['pouls'] ?? null) ?> BPM</span>
        </div>

        <!-- ORDONNANCE -->

        <h2>Ordonnance médicale</h2>

        <?php if ($erreurOrdonnance): ?>

            <div class="erreur">
                <?= afficher($erreurOrdonnance) ?>
            </div>

        <?php elseif ($ordonnance): ?>

            <div class="information">
                <span class="label">Référence ordonnance</span>
                <span>#<?= afficher($ordonnance['id'] ?? null) ?></span>
            </div>

            <div class="information">
                <span class="label">Date de création</span>
                <span>
                    <?= afficher(formaterDate($ordonnance['dateCreation'] ?? null)) ?>
                </span>
            </div>

            <?php if (!empty($ordonnance['lignes']) && is_array($ordonnance['lignes'])): ?>

                <h3>Médicaments prescrits</h3>

                <?php foreach ($ordonnance['lignes'] as $ligne): ?>

                    <div class="medicament">

                        <div class="medicament-nom">
                            <?= afficher($ligne['medicament'] ?? null) ?>
                        </div>

                        <div class="information">
                            <span class="label">Posologie</span>
                            <span><?= afficher($ligne['posologie'] ?? null) ?></span>
                        </div>

                        <div class="information">
                            <span class="label">Durée</span>
                            <span><?= afficher($ligne['duree'] ?? null) ?></span>
                        </div>

                        <div class="information">
                            <span class="label">Fréquence</span>
                            <span><?= afficher($ligne['frequence'] ?? null) ?></span>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty">
                    Aucun médicament enregistré dans cette ordonnance.
                </p>

            <?php endif; ?>

        <?php else: ?>

            <p class="empty">
                Aucune ordonnance n'a encore été enregistrée pour cette consultation.
            </p>

        <?php endif; ?>

    </div>

<?php endif; ?>

</body>
</html>
