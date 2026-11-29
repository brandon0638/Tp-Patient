<?php

require __DIR__ . '/vendor/autoload.php';

use Qrc\QrCode;
use Qrc\Renderer\JpegRenderer;

$apiBase    = 'http://localhost:8080/patient';
$cdnBase    = 'D:/usr/local/cdn/patient';
$cdnUrl     = 'http://localhost:7777/patient';
$cookieFile = sys_get_temp_dir() . '/patient_java_cookie.txt';

// 1. Login Java
$ch = curl_init("$apiBase/login?role=MEDECIN");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEJAR      => $cookieFile,
    CURLOPT_COOKIEFILE     => $cookieFile,
]);
curl_exec($ch);

// 2. getAll (JSON)
$ch = curl_init("$apiBase/patients");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_COOKIEFILE     => $cookieFile,
]);
$patients = json_decode(curl_exec($ch), true);

if (!is_array($patients)) {
    exit("Erreur : impossible de recuperer les patients\n");
}

echo count($patients) . " patient(s) trouve(s)\n";

// 3. Generer un QR par patient (si absent)
foreach ($patients as $patient) {
    $id   = (int) $patient['id'];
    $dir  = "$cdnBase/$id/qrcode";
    $file = "$dir/1-qrcode.jpeg";

    if (file_exists($file)) {
        echo "Patient $id : deja existant\n";
        continue;
    }

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    QrCode::newInstance(new JpegRenderer())
        ->setData("$cdnUrl/$id")
        ->render()
        ->toFile($file);

    echo "Patient $id : QR genere\n";
}

echo "Termine.\n";