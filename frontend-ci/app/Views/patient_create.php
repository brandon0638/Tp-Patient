<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau patient</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">P</div>
            <div>
                <h2>Patient</h2>
                <span>Gestion médicale</span>
            </div>
        </div>
        <nav class="menu">
            <a href="<?= base_url('patients') ?>" class="menu-item active">
                Patients
            </a>
        </nav>
    </aside>


    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div>
                <h1>Nouveau patient</h1>
                <p>Créer une nouvelle fiche patient</p>
            </div>
            <div class="user">
                <div class="avatar">M</div>
                <div>
                    <strong>Médecin</strong>
                    <small>Administrateur</small>
                </div>
                <a href="<?= base_url('logout') ?>" class="logout-link">
                    Déconnexion
                </a>
            </div>
        </header>


        <section class="content">

            <div class="page-header">
                <div>
                    <h2>Nouveau patient</h2>
                    <p>Remplissez les informations du patient.</p>
                </div>
                <a href="<?= base_url('patients') ?>" class="btn-primary">
                    ← Retour
                </a>
            </div>


            <!-- ERREUR -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="error-message">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>


            <!-- FORMULAIRE -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3>Informations du patient</h3>
                        <p>Tous les champs sont obligatoires.</p>
                    </div>
                </div>

                <form method="post" action="<?= base_url('patients/create') ?>">

                    <div class="detail-grid">

                        <!-- NOM -->
                        <div class="detail-item">
                            <span class="detail-label">Nom</span>
                            <input
                                type="text"
                                name="nom"
                                value="<?= esc(old('nom')) ?>"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                        </div>

                        <!-- PRENOM -->
                        <div class="detail-item">
                            <span class="detail-label">Prénom</span>
                            <input
                                type="text"
                                name="prenom"
                                value="<?= esc(old('prenom')) ?>"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                        </div>

                        <!-- SEXE -->
                        <div class="detail-item">
                            <span class="detail-label">Sexe</span>
                            <select
                                name="sexe"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                                <option value="">-- Choisir --</option>
                                <option value="Homme" <?= old('sexe') === 'Homme' ? 'selected' : '' ?>>Homme</option>
                                <option value="Femme" <?= old('sexe') === 'Femme' ? 'selected' : '' ?>>Femme</option>
                            </select>
                        </div>

                        <!-- DATE NAISSANCE -->
                        <div class="detail-item">
                            <span class="detail-label">Date de naissance</span>
                            <input
                                type="date"
                                name="dateNaissance"
                                value="<?= esc(old('dateNaissance')) ?>"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                        </div>

                        <!-- TELEPHONE -->
                        <div class="detail-item">
                            <span class="detail-label">Téléphone</span>
                            <input
                                type="text"
                                name="telephone"
                                value="<?= esc(old('telephone')) ?>"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                        </div>

                        <!-- ADRESSE -->
                        <div class="detail-item">
                            <span class="detail-label">Adresse</span>
                            <input
                                type="text"
                                name="adresse"
                                value="<?= esc(old('adresse')) ?>"
                                required
                                style="width:100%;box-sizing:border-box;padding:10px;margin-top:6px;border:1px solid #d1d5db;border-radius:6px;"
                            >
                        </div>

                    </div>

                    <div style="margin-top: 25px;">
                        <button type="submit" class="btn-primary">
                            Enregistrer
                        </button>
                        <a
                            href="<?= base_url('patients') ?>"
                            style="display:inline-block;margin-left:10px;padding:10px 15px;background:#e5e7eb;color:#374151;text-decoration:none;border-radius:6px;"
                        >
                            Annuler
                        </a>
                    </div>

                </form>
            </div>

        </section>

    </main>

</div>

<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>

</html>