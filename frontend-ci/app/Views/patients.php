
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patients</title>

    <link rel="stylesheet" href="/assets/css/style.css">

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
                <h2>Patient</h2>
                <span>Gestion médicale</span>
            </div>

        </div>


        <nav class="menu">

            <a href="/patients" class="menu-item active">
                Patients
            </a>

        </nav>

    </aside>


    <!-- =========================
         CONTENU
    ========================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <h1>Patients</h1>

                <p>
                    Gestion des patients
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
                    href="/logout"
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


            <div class="page-header">

                <div>

                    <h2>
                        Liste des patients
                    </h2>

                    <p>
                        Retrouvez tous les patients enregistrés.
                    </p>

                </div>


                <a href="<?= base_url('patients/create') ?>" class="btn-primary">
                    + Nouveau patient
                </a>

            </div>


            <!-- =========================
                 STATISTIQUE
            ========================== -->

            <div class="stats">

                <div class="stat-card">

                    <div class="stat-icon">
                        P
                    </div>

                    <div>

                        <span>
                            Total patients
                        </span>

                        <strong>
                            <?= count($patients) ?>
                        </strong>

                    </div>

                </div>

            </div>


            <!-- =========================
                 TABLEAU
            ========================== -->

            <div class="card">

                <div class="card-header">

                    <div>

                        <h3>
                            Patients
                        </h3>

                        <p>
                            Liste des patients enregistrés
                        </p>

                    </div>

                    <input
                        type="text"
                        id="searchPatient"
                        class="search"
                        placeholder="Rechercher un patient..."
                    >

                </div>


                <div class="table-container">

                    <table>

                        <thead>

                        <tr>

                            <th>ID</th>

                            <th>Nom</th>

                            <th>Prénom</th>

                            <th>Date de naissance</th>

                            <th>Sexe</th>

                            <th>Téléphone</th>

                            <th>Action</th>

                        </tr>

                        </thead>


                        <tbody>

                        <?php if (!empty($patients)): ?>

                            <?php foreach ($patients as $patient): ?>

                                <tr>

                                    <td>
                                        <?= esc($patient['id']) ?>
                                    </td>

                                    <td>
                                        <?= esc($patient['nom']) ?>
                                    </td>

                                    <td>
                                        <?= esc($patient['prenom']) ?>
                                    </td>

                                    <td>

                                        <?php

                                        $date = $patient['dateNaissance'] ?? null;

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

                                    </td>

                                    <td>
                                        <?= esc($patient['sexe']) ?>
                                    </td>

                                    <td>
                                        <?= esc($patient['telephone']) ?>
                                    </td>

                                    <td>

                                        <a
                                            href="/patients/<?= $patient['id'] ?>"
                                            class="btn-primary"
                                        >
                                            Voir
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td
                                    colspan="7"
                                    class="empty"
                                >
                                    Aucun patient trouvé.
                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- ERREUR -->

            <?php if (isset($error)): ?>

                <div class="error-message">

                    <?= esc($error) ?>

                </div>

            <?php endif; ?>


        </section>

    </main>

</div>


<script src="/assets/js/app.js"></script>

</body>

</html>
