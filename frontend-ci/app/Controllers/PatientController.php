<?php

namespace App\Controllers;

use App\Services\PatientApi;

class PatientController extends BaseController
{
    /*
     * Liste des patients
     */
    public function index()
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        $api = new PatientApi();

        try {

            $patients = $api->getAll();

            return view('patients', [
                'patients' => $patients
            ]);

        } catch (\Exception $e) {

            return view('patients', [
                'patients' => [],
                'error' => $e->getMessage()
            ]);
        }
    }


    /*
     * Détail d'un patient
     */
    public function detail($id)
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        $api = new PatientApi();

        try {

            $patient =
                $api->getById((int) $id);

            return view('patient_detail', [
                'patient' => $patient
            ]);

        } catch (\Exception $e) {

            return view('patient_detail', [
                'patient' => [],
                'error' => $e->getMessage()
            ]);
        }
    }


    
    public function update()
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        $id = (int) $this->request->getPost('id');

        $patient = [
            'id'            => $id,
            'nom'           => $this->request->getPost('nom'),
            'prenom'        => $this->request->getPost('prenom'),
            'sexe'          => $this->request->getPost('sexe'),
            'dateNaissance' => $this->request->getPost('dateNaissance'),
            'telephone'     => $this->request->getPost('telephone'),
            'adresse'       => $this->request->getPost('adresse'),
        ];

        try {
            $api = new PatientApi();
            $api->update($patient);

            return redirect()
                ->to('/patients/' . $id)
                ->with('success', 'Patient modifie avec succes.');

        } catch (\Exception $e) {
            return redirect()
                ->to('/patients/' . $id)
                ->with('error', $e->getMessage());
        }
    }


    
    public function delete()
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        $id = (int) $this->request->getPost('id');

        try {
            $api = new PatientApi();
            $api->delete($id);

            return redirect()
                ->to('/patients')
                ->with('success', 'Patient supprime avec succes.');

        } catch (\Exception $e) {
            return redirect()
                ->to('/patients/' . $id)
                ->with('error', $e->getMessage());
        }
    }

    public function createForm()
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        return view('patient_create');
    }


    
    public function create()
    {
        if (!session()->get('connected')) {
            return redirect()->to('/login');
        }

        $patient = [
            'nom'           => $this->request->getPost('nom'),
            'prenom'        => $this->request->getPost('prenom'),
            'sexe'          => $this->request->getPost('sexe'),
            'dateNaissance' => $this->request->getPost('dateNaissance'),
            'telephone'     => $this->request->getPost('telephone'),
            'adresse'       => $this->request->getPost('adresse'),
        ];

        try {
            $api = new PatientApi();
            $created = $api->create($patient);

            return redirect()
                ->to('/patients/' . $created['id'])
                ->with('success', 'Patient cree avec succes.');

        } catch (\Exception $e) {
            return redirect()
                ->to('/patients/create')
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    public function publicInfo($id)
    {
        $api = new PatientApi();

        try {
            $patient = $api->getById((int) $id);

            // Infos LIMITEES (pas d'adresse, pas de telephone)
            $limited = [
                'id'     => $patient['id'],
                'nom'    => $patient['nom'],
                'prenom' => $patient['prenom'],
                'sexe'   => $patient['sexe'],
            ];

            return view('patient_public', ['patient' => $limited]);

        } catch (\Exception $e) {
            return view('patient_public', ['error' => 'Patient introuvable']);
        }
    }
}
