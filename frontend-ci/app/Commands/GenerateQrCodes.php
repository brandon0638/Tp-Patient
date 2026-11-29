<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\PatientApi;
use Qrc\QrCode;
use Qrc\Renderer\JpegRenderer;

class GenerateQrCodes extends BaseCommand
{
    protected $group       = 'Patient';
    protected $name        = 'qr:generate';
    protected $description = 'Genere les QR codes pour les patients qui n\'en ont pas';

    // Chemin CDN sur D:
    private string $cdnBase = 'D:/usr/local/cdn/patient';

    public function run(array $params)
    {
        CLI::write('Recuperation des patients via API Java...', 'yellow');

        try {
            $api = new PatientApi();
            $patients = $api->getAll();
        } catch (\Exception $e) {
            CLI::error('Erreur API : ' . $e->getMessage());
            return EXIT_ERROR;
        }

        CLI::write(count($patients) . ' patient(s) trouve(s).', 'green');

        $generated = 0;
        $skipped   = 0;

        foreach ($patients as $patient) {
            $id = (int) $patient['id'];

            // Dossier : D:/usr/local/cdn/patient/[id]/qrcode/
            $dir  = $this->cdnBase . '/' . $id . '/qrcode';
            $file = $dir . '/1-qrcode.jpeg';

            // Deja un QR ? On skip
            if (file_exists($file)) {
                CLI::write("Patient $id : QR deja existant, skip.", 'light_gray');
                $skipped++;
                continue;
            }

            // Creer le dossier si absent
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            // URL cible encodee dans le QR (page publique CodeIgniter)
            $url = "http://localhost:8081/patient/qr/" . $id;

            // Generation JPEG
            try {
                $renderer = new JpegRenderer();
                QrCode::newInstance($renderer)
                    ->setData($url)
                    ->render()
                    ->toFile($file);

                CLI::write("Patient $id : QR genere -> $file", 'green');
                $generated++;
            } catch (\Exception $e) {
                CLI::error("Patient $id : erreur generation -> " . $e->getMessage());
            }
        }

        CLI::write("Termine. Generes : $generated | Skippes : $skipped", 'cyan');
        return EXIT_SUCCESS;
    }
}