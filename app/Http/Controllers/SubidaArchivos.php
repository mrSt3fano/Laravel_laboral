<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class SubidaArchivos extends Controller
{
    public function subirADrive(Request $request)
    {
        // 1. Validar que llegó el archivo
        if (!$request->hasFile('cv')) {
            return "Error: No se seleccionó ningún archivo.";
        }

        $file = $request->file('cv');

        // 2. Configurar el Cliente de Google con OAuth 2.0
        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->refreshToken(env('GOOGLE_REFRESH_TOKEN'));

        $service = new Drive($client);

        // 3. Definir Metadatos del archivo
        $fileMetadata = new DriveFile([
            'name' => time() . '_' . $file->getClientOriginalName(),
            'parents' => [env('GOOGLE_DRIVE_FOLDER_ID')]
        ]);

        try {
            // 4. Ejecutar la subida
            $content = file_get_contents($file->getRealPath());
            $archivoSubido = $service->files->create($fileMetadata, [
                'data' => $content,
                'mimeType' => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields' => 'id'
            ]);

            return "¡ÉXITO TOTAL! 🐦‍⬛ Archivo subido a tu Drive personal. ID: " . $archivoSubido->id;

        } catch (\Exception $e) {
            return "Error de Google Drive: " . $e->getMessage();
        }
    }
}
