<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Connexion - Patient</title>

    <link
        rel="stylesheet"
        href="/assets/css/style.css"
    >

</head>


<body class="login-page">

<div class="login-container">

    <div class="login-card">


        <!-- LOGO -->

        <div class="login-logo">
            P
        </div>


        <h1>
            Gestion des patients
        </h1>

        <p class="login-subtitle">
            Connectez-vous à votre espace médecin
        </p>


        <!-- ERREUR -->

        <?php if (session()->getFlashdata('error')): ?>

            <div class="login-error">

                <?= esc(
                    session()->getFlashdata('error')
                ) ?>

            </div>

        <?php endif; ?>


        <!-- FORMULAIRE -->

        <form
            method="post"
            action="/login"
        >

            <div class="form-group">

                <label>
                    Rôle
                </label>

                <select name="role">

                    <option value="MEDECIN">
                        Médecin
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="login-button"
            >
                Se connecter
            </button>

        </form>


        <div class="login-footer">
            Application de gestion médicale
        </div>

    </div>

</div>


<script src="/assets/js/app.js"></script>

</body>

</html>
