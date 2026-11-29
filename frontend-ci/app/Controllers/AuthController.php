<?php

namespace App\Controllers;

use App\Services\PatientApi;

class AuthController extends BaseController
{
    public function login()
    {
        return view('login');
    }


    public function authenticate()
{
    $role = $this->request->getPost('role');

    if ($role !== 'MEDECIN') {
        return redirect()
            ->to('/login')
            ->with('error', 'Role invalide.');
    }

    try {
        $api = new PatientApi();
        $api->login($role);

        session()->set([
            'connected' => true,
            'role'      => $role,
        ]);

        return redirect()->to('/patients');

    } catch (\Exception $e) {
        return redirect()
            ->to('/login')
            ->with('error', 'Connexion impossible a Java.');
    }
}


    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
