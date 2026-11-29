<?php

namespace App\Services;

class PatientApi
{
    private string $url = 'http://localhost:8080/patient';
    private string $cookieFile;
    private bool $logged = false;

    public function __construct()
    {
        $this->cookieFile = sys_get_temp_dir() . '/patient_java_cookie.txt';
    }

    /*
     * =========================
     * CONNEXION JAVA
     * =========================
     */
    public function login(string $role = 'MEDECIN'): bool
    {
        $url = $this->url . '/login?role=' . urlencode($role);

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR      => $this->cookieFile,
            CURLOPT_COOKIEFILE     => $this->cookieFile,
            CURLOPT_TIMEOUT        => 10,
        ]);

        $response = curl_exec($ch);
        $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \Exception('Erreur connexion Java : ' . $error);
        }
        if ($status !== 200) {
            throw new \Exception('Connexion Java refusee. HTTP : ' . $status);
        }

        $this->logged = true;
        return true;
    }

    /*
     * =========================
     * LISTE DES PATIENTS
     * =========================
     */
    public function getAll(): array
    {
        return $this->json($this->request('/patients'));
    }

    /*
     * =========================
     * PATIENT PAR ID
     * =========================
     */
    public function getById(int $id): array
    {
        return $this->json(
            $this->request('/patients/detail?id=' . $id)
        );
    }

    /*
     * =========================
     * MODIFIER PATIENT
     * =========================
     */
    public function update(array $p): string
    {
        return $this->request('/patients/update', [
            'patient.id'            => $p['id'],
            'patient.nom'           => $p['nom'],
            'patient.prenom'        => $p['prenom'],
            'patient.sexe'          => $p['sexe'],
            'patient.dateNaissance' => $p['dateNaissance'],
            'patient.telephone'     => $p['telephone'],
            'patient.adresse'       => $p['adresse'],
        ]);
    }

    /*
     * =========================
     * SUPPRIMER PATIENT
     * =========================
     */
    public function delete(int $id): string
    {
        return $this->request('/patients/delete', ['id' => $id]);
    }

    /*
     * =========================
     * REQUETE GENERIQUE
     * =========================
     */
    private function request(string $path, ?array $post = null): string
    {
        if (!$this->logged) {
            $this->login('MEDECIN');
        }

        $ch = curl_init($this->url . $path);

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEFILE     => $this->cookieFile,
            CURLOPT_TIMEOUT        => 10,
        ];

        if ($post !== null) {
            $opts[CURLOPT_POST]       = true;
            $opts[CURLOPT_POSTFIELDS] = $post;
        }

        curl_setopt_array($ch, $opts);

        $response = curl_exec($ch);
        $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \Exception('Erreur API Java : ' . $error);
        }
        if ($status !== 200) {
            throw new \Exception(
                'Erreur API Java. HTTP ' . $status . ' : ' . $response
            );
        }

        return $response;
    }

    /*
     * =========================
     * JSON
     * =========================
     */
    private function json(string $response): array
    {
        $data = json_decode($response, true);

        if (!is_array($data)) {
            throw new \Exception('Reponse JSON invalide : ' . $response);
        }

        return $data;
    }

    public function create(array $p): array
    {
        $response = $this->request('/patients', [
            'patient.nom'           => $p['nom'],
            'patient.prenom'        => $p['prenom'],
            'patient.sexe'          => $p['sexe'],
            'patient.dateNaissance' => $p['dateNaissance'],
            'patient.telephone'     => $p['telephone'],
            'patient.adresse'       => $p['adresse'],
        ]);

        return $this->json($response);
    }
}