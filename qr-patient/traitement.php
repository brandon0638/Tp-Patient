<?php

require_once __DIR__ . '/config.php';

//initialisation

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$patient = null;
$erreur = null;

//verification identifiant
if (!$id || $id <= 0) {

    $erreur = "Identifiant du patient invalide.";

} else {

   //initialsation session

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,

        // Activer la gestion des cookies en mémoire
        CURLOPT_COOKIEFILE => '',

        // Accepter les réponses JSON
        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ]
    ]);

    //authentification aupres de java

    $urlLogin = API_URL . '/login?role=MEDECIN';

    curl_setopt($curl, CURLOPT_URL, $urlLogin);
    curl_setopt($curl, CURLOPT_HTTPGET, true);

    $reponseLogin = curl_exec($curl);
    $erreurLogin = curl_error($curl);
    $codeLogin = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($reponseLogin === false) {

        $erreur = "Erreur de connexion au serveur Java : " . $erreurLogin;

    } elseif ($codeLogin < 200 || $codeLogin >= 400) {

        $erreur = "Echec de l'authentification Java.";
        $erreur .= " HTTP : " . $codeLogin;
        $erreur .= " | Réponse : " . substr($reponseLogin, 0, 500);

    } else {

       //recuperation patient via api

        $urlPatient = API_URL . '/patients/detail?id=' . $id;

        curl_setopt($curl, CURLOPT_URL, $urlPatient);

        $reponse = curl_exec($curl);
        $erreurCurl = curl_error($curl);
        $codeHTTP = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        //verification reponse

        if ($reponse === false) {

            $erreur = "Erreur lors de l'appel de l'API : " . $erreurCurl;

        } elseif ($codeHTTP !== 200) {

            $erreur = "Erreur API HTTP : " . $codeHTTP;
            $erreur .= " | Réponse : " . substr($reponse, 0, 500);

        } else {

           //convertion json en tableau php
            $donnees = json_decode($reponse, true);

            if (!is_array($donnees)) {

                $erreur = "La réponse de l'API n'est pas un JSON valide.";

            } else {

                // Gestion des éventuelles enveloppes JSON
                if (isset($donnees['patient']) && is_array($donnees['patient'])) {

                    $donnees = $donnees['patient'];

                } elseif (isset($donnees['data']) && is_array($donnees['data'])) {

                    $donnees = $donnees['data'];
                }

                // Vérifier que le patient existe
                if (isset($donnees['id'])) {

                    $patient = $donnees;

                } else {

                    $erreur = "Les informations du patient sont introuvables.";
                }
            }
        }
    }

    // Pas de curl_close() 
}

//fonction securisation html

function afficher($valeur): string
{
    if (is_array($valeur)) {
        $valeur = implode('/', $valeur);
    }

    return htmlspecialchars(
        (string)($valeur ?? 'Non renseigné'),
        ENT_QUOTES,
        'UTF-8'
    );
}

//formatage date
function formaterDate($date): string
{
    // Format tableau : [année, mois, jour]
    if (is_array($date) && count($date) >= 3) {

        return sprintf(
            '%02d/%02d/%04d',
            $date[2],
            $date[1],
            $date[0]
        );
    }

    if (is_string($date) && $date !== '') {

        $timestamp = strtotime($date);

        if ($timestamp !== false) {
            return date('d/m/Y', $timestamp);
        }
    }

    return 'Non renseignée';
}
