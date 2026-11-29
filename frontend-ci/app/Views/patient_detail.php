<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Patient
    </title>

    <link
        rel="stylesheet"
        href="<?= base_url('assets/css/style.css') ?>"
    >

</head>


<body>

<div class="app">


    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                P
            </div>

            <div>

                <h2>
                    Patient
                </h2>

                <span>
                    Gestion médicale
                </span>

            </div>

        </div>


        <nav class="menu">

            <a
                href="<?= base_url('patients') ?>"
                class="menu-item active"
            >
                Patients
            </a>

        </nav>

    </aside>



    <!-- =========================
         CONTENU
    ========================== -->

    <main class="main">


        <!-- =========================
             TOPBAR
        ========================== -->

        <header class="topbar">

            <div>

                <h1>
                    Patient
                </h1>

                <p>
                    Fiche du patient
                </p>

            </div>


            <div class="user">

                <div class="avatar">
                    M
                </div>

                <div>

                    <strong>
                        Médecin
                    </strong>

                    <small>
                        Administrateur
                    </small>

                </div>


                <a
                    href="<?= base_url('logout') ?>"
                    class="logout-link"
                >
                    Déconnexion
                </a>

            </div>

        </header>



        <!-- =========================
             PAGE
        ========================== -->

        <?php if (session()->getFlashdata('success')): ?>
            <div class="success-message">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-message">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        <section class="content">


            <!-- =========================
                 RETOUR
            ========================== -->

            <div class="page-header">

                <div>

                    <h2>
                        Fiche du patient
                    </h2>

                    <p>
                        Informations et modification du patient.
                    </p>

                </div>


                <a
                    href="<?= base_url('patients') ?>"
                    class="btn-primary"
                >
                    ← Retour
                </a>

            </div>



            <!-- =========================
                 ERREUR
            ========================== -->

            <?php if (session()->getFlashdata('success')): ?>
                <div class="success-message">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="error-message">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <?= esc($error) ?>
                </div>
            <?php endif; ?>



            <?php if (!empty($patient)): ?>


                <!-- =========================
                     INFORMATIONS
                ========================== -->

                <div class="card">

                    <div class="card-header">

                        <div>

                            <h3>
                                Informations du patient
                            </h3>

                            <p>
                                Détails du patient enregistré.
                            </p>

                        </div>

                    </div>


                    <div class="detail-grid">


                        <!-- ID -->

                        <div class="detail-item">

                            <span class="detail-label">
                                ID
                            </span>

                            <strong>
                                <?= esc($patient['id']) ?>
                            </strong>

                        </div>



                        <!-- NOM -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Nom
                            </span>

                            <strong>
                                <?= esc($patient['nom']) ?>
                            </strong>

                        </div>



                        <!-- PRÉNOM -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Prénom
                            </span>

                            <strong>
                                <?= esc($patient['prenom']) ?>
                            </strong>

                        </div>



                        <!-- DATE DE NAISSANCE -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Date de naissance
                            </span>

                            <strong>

                                <?php

                                $date =
                                    $patient['dateNaissance']
                                    ?? null;

                                if (is_array($date)) {

                                    echo sprintf(
                                        '%02d/%02d/%04d',
                                        $date[2],
                                        $date[1],
                                        $date[0]
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </strong>

                        </div>



                        <!-- SEXE -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Sexe
                            </span>

                            <strong>
                                <?= esc($patient['sexe']) ?>
                            </strong>

                        </div>



                        <!-- TÉLÉPHONE -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Téléphone
                            </span>

                            <strong>
                                <?= esc($patient['telephone']) ?>
                            </strong>

                        </div>



                        <!-- ADRESSE -->

                        <div class="detail-item">

                            <span class="detail-label">
                                Adresse
                            </span>

                            <strong>
                                <?= esc($patient['adresse']) ?>
                            </strong>

                        </div>


                    </div>

                </div>



                <!-- =========================
                     MODIFICATION
                ========================== -->

                <div
                    class="card"
                    style="margin-top: 20px;"
                >

                    <div class="card-header">

                        <div>

                            <h3>
                                Modifier le patient
                            </h3>

                            <p>
                                Modifiez les informations du patient.
                            </p>

                        </div>

                    </div>


                    <form
                        method="post"
                        action="<?= base_url('patients/update') ?>"
                    >


                        <input
                            type="hidden"
                            name="id"
                            value="<?= esc($patient['id']) ?>"
                        >


                        <div class="detail-grid">


                            <!-- NOM -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Nom
                                </span>

                                <input
                                    type="text"
                                    name="nom"
                                    value="<?= esc($patient['nom']) ?>"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                            </div>



                            <!-- PRÉNOM -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Prénom
                                </span>

                                <input
                                    type="text"
                                    name="prenom"
                                    value="<?= esc($patient['prenom']) ?>"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                            </div>



                            <!-- SEXE -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Sexe
                                </span>

                                <select
                                    name="sexe"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                                    <option
                                        value="Homme"
                                        <?= ($patient['sexe'] === 'Homme')
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        Homme
                                    </option>

                                    <option
                                        value="Femme"
                                        <?= ($patient['sexe'] === 'Femme')
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        Femme
                                    </option>

                                </select>

                            </div>



                            <!-- DATE -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Date de naissance
                                </span>


                                <?php

                                $dateInput = '';

                                if (
                                    is_array(
                                        $patient['dateNaissance']
                                    )
                                ) {

                                    $dateInput = sprintf(
                                        '%04d-%02d-%02d',
                                        $patient['dateNaissance'][0],
                                        $patient['dateNaissance'][1],
                                        $patient['dateNaissance'][2]
                                    );

                                }

                                ?>


                                <input
                                    type="date"
                                    name="dateNaissance"
                                    value="<?= esc($dateInput) ?>"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                            </div>



                            <!-- TÉLÉPHONE -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Téléphone
                                </span>

                                <input
                                    type="text"
                                    name="telephone"
                                    value="<?= esc($patient['telephone']) ?>"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                            </div>



                            <!-- ADRESSE -->

                            <div class="detail-item">

                                <span class="detail-label">
                                    Adresse
                                </span>

                                <input
                                    type="text"
                                    name="adresse"
                                    value="<?= esc($patient['adresse']) ?>"
                                    required
                                    style="
                                        width: 100%;
                                        box-sizing: border-box;
                                        padding: 10px;
                                        margin-top: 6px;
                                        border: 1px solid #d1d5db;
                                        border-radius: 6px;
                                    "
                                >

                            </div>


                        </div>


                        <!-- BOUTONS -->

                        <div style="margin-top: 25px;">

                            <button
                                type="submit"
                                class="btn-primary"
                            >
                                Enregistrer les modifications
                            </button>


                            <a
                                href="<?= base_url('patients') ?>"
                                style="
                                    display: inline-block;
                                    margin-left: 10px;
                                    padding: 10px 15px;
                                    background: #e5e7eb;
                                    color: #374151;
                                    text-decoration: none;
                                    border-radius: 6px;
                                "
                            >
                                Annuler
                            </a>

                        </div>

                    </form>

                </div>



                <!-- =========================
                     SUPPRESSION
                ========================== -->

                <div
                    class="card"
                    style="
                        margin-top: 20px;
                        border: 1px solid #fecaca;
                    "
                >

                    <div class="card-header">

                        <div>

                            <h3 style="color: #991b1b;">
                                Supprimer le patient
                            </h3>

                            <p>
                                Cette action est définitive.
                            </p>

                        </div>

                    </div>


                    <form
                        method="post"
                        action="<?= base_url('patients/delete') ?>"
                        onsubmit="
                            return confirm(
                                'Voulez-vous vraiment supprimer ce patient ?'
                            );
                        "
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= esc($patient['id']) ?>"
                        >


                        <button
                            type="submit"
                            style="
                                background: #dc2626;
                                color: white;
                                border: none;
                                padding: 10px 15px;
                                border-radius: 6px;
                                cursor: pointer;
                                font-weight: 600;
                            "
                        >
                            Supprimer le patient
                        </button>

                    </form>

                </div>


            <?php else: ?>

                <div class="error-message">
                    Patient introuvable.
                </div>

            <?php endif; ?>


        </section>

    </main>

</div>


<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>

</html>
