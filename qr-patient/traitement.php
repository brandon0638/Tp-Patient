
<?php

require_once __DIR__ . '/config.php';

// =====================================================
// 1. INITIALISATION
// =====================================================

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$consultation = null;
$patient = null;
$ordonnance = null;

$erreur = null;
$erreurOrdonnance = null;

// =====================================================
// 2. VERIFICATION DE L'IDENTIFIANT
// =====================================================

if (!$id || $id <= 0) {

    $erreur = "Identifiant de consultation invalide.";

} else {

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_COOKIEFILE => '',
        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ]
    ]);

    // =================================================
    // 3. AUTHENTIFICATION AUPRES DE L'API JAVA
    // =================================================

    curl_setopt_array($curl, [
        CURLOPT_URL => API_URL . '/login',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'email' => 'hery.rakoto@gmail.com',
            'motDePasse' => 'Medecin123!'
        ])
    ]);

    $reponseLogin = curl_exec($curl);
    $codeLogin = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($reponseLogin === false) {

        $erreur = "Erreur de connexion Java : " . curl_error($curl);

    } elseif ($codeLogin < 200 || $codeLogin >= 400) {

        $erreur = "Échec de l'authentification Java.";
        $erreur .= " HTTP : " . $codeLogin;
        $erreur .= " | Réponse : " . substr($reponseLogin, 0, 500);

    } else {

        // =================================================
        // 4. RECUPERATION DE LA CONSULTATION
        // =================================================

        curl_setopt_array($curl, [
            CURLOPT_URL => API_URL . '/consultations/detail?id=' . $id,
            CURLOPT_POST => false,
            CURLOPT_POSTFIELDS => null,
            CURLOPT_HTTPGET => true
        ]);

        $reponse = curl_exec($curl);
        $codeHTTP = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($reponse === false) {

            $erreur = "Erreur API consultation : " . curl_error($curl);

        } elseif ($codeHTTP !== 200) {

            $erreur = "Erreur API consultation HTTP : " . $codeHTTP;
            $erreur .= " | Réponse : " . substr($reponse, 0, 500);

        } else {

            $donnees = json_decode($reponse, true);

            if (isset($donnees['consultation'])) {

                $donnees = $donnees['consultation'];

            } elseif (isset($donnees['data'])) {

                $donnees = $donnees['data'];
            }

            if (is_array($donnees) && isset($donnees['id'])) {

                $consultation = $donnees;

            } else {

                $erreur = "Les informations de la consultation sont introuvables.";
            }
        }

        // =================================================
        // 5. RECUPERATION DU PATIENT
        // =================================================

        if ($consultation !== null && $erreur === null) {

            $idPatient = $consultation['idPatient'] ?? null;

            if (!$idPatient) {

                $erreur = "Identifiant du patient absent de la consultation.";

            } else {

                curl_setopt_array($curl, [
                    CURLOPT_URL => API_URL . '/patients/detail?id=' . $idPatient,
                    CURLOPT_POST => false,
                    CURLOPT_POSTFIELDS => null,
                    CURLOPT_HTTPGET => true
                ]);

                $reponsePatient = curl_exec($curl);
                $codePatient = curl_getinfo($curl, CURLINFO_HTTP_CODE);

                if ($reponsePatient === false) {

                    $erreur = "Erreur API patient : " . curl_error($curl);

                } elseif ($codePatient !== 200) {

                    $erreur = "Erreur API patient HTTP : " . $codePatient;
                    $erreur .= " | Réponse : " . substr($reponsePatient, 0, 500);

                } else {

                    $donneesPatient = json_decode($reponsePatient, true);

                    if (isset($donneesPatient['patient'])) {

                        $donneesPatient = $donneesPatient['patient'];

                    } elseif (isset($donneesPatient['data'])) {

                        $donneesPatient = $donneesPatient['data'];
                    }

                    if (is_array($donneesPatient) && isset($donneesPatient['id'])) {

                        $patient = $donneesPatient;

                    } else {

                        $erreur = "Les informations du patient sont introuvables.";
                    }
                }
            }
        }

        // =================================================
        // 6. RECUPERATION DE L'ORDONNANCE
        // =================================================

        if ($consultation !== null && $erreur === null) {

            curl_setopt_array($curl, [
                CURLOPT_URL => API_URL . '/ordonnances/consultation?id=' . $id,
                CURLOPT_POST => false,
                CURLOPT_POSTFIELDS => null,
                CURLOPT_HTTPGET => true
            ]);

            $reponseOrdonnance = curl_exec($curl);
            $codeOrdonnance = curl_getinfo($curl, CURLINFO_HTTP_CODE);

            if ($reponseOrdonnance === false) {

                $erreurOrdonnance = "Erreur lors de la récupération de l'ordonnance : "
                    . curl_error($curl);

            } elseif ($codeOrdonnance === 404) {

                // Aucune ordonnance enregistrée
                $ordonnance = null;

            } elseif ($codeOrdonnance === 200) {

                $donneesOrdonnance = json_decode($reponseOrdonnance, true);

                if (json_last_error() !== JSON_ERROR_NONE) {

                    $erreurOrdonnance = "Réponse JSON de l'ordonnance invalide.";

                } elseif ($donneesOrdonnance === null) {

                    // L'API renvoie null lorsqu'il n'existe aucune ordonnance
                    $ordonnance = null;

                } else {

                    // Gestion des réponses encapsulées
                    if (isset($donneesOrdonnance['ordonnance'])) {

                        $donneesOrdonnance = $donneesOrdonnance['ordonnance'];

                    } elseif (isset($donneesOrdonnance['data'])) {

                        $donneesOrdonnance = $donneesOrdonnance['data'];
                    }

                    if (
                        is_array($donneesOrdonnance)
                        && isset($donneesOrdonnance['id'])
                    ) {

                        $ordonnance = $donneesOrdonnance;

                    } else {

                        $erreurOrdonnance = "Réponse de l'ordonnance invalide.";
                    }
                }

            } else {

                $erreurOrdonnance = "Erreur API ordonnance HTTP : "
                    . $codeOrdonnance;
                $erreurOrdonnance .= " | Réponse : "
                    . substr($reponseOrdonnance, 0, 500);
            }
        }
    }

    // Fermeture de la connexion cURL
    unset($curl);
}

// =====================================================
// 7. SECURISATION HTML
// =====================================================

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

// =====================================================
// 8. FORMATAGE DES DATES
// =====================================================

function formaterDate($date): string
{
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

            return date('d/m/Y H:i', $timestamp);
        }
    }

    return 'Non renseignée';
}
