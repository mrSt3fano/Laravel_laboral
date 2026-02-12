<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Illuminate\Support\Facades\Http; // Importante para la lectura de la IA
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


        // 4. Ejecutar la subida
        $content = file_get_contents($file->getRealPath());
        $archivoSubido = $service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => $file->getMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id'
        ]);


        // ======= PARTE 2: ANÁLISIS CON GEMINI 1.5 FLASH =========
        $apiKey = env('GEMINI_API_KEY');
        // $url = "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        // Convertimos el PDF a Base64 para enviarlo
        $base64File = base64_encode($content);

        $prompt = "Extrae la información de este CV en un JSON con esta estructura exacta:
           {
             \"nombre_completo\": \"string\",
             \"email\": \"string\",
             \"telefono\": \"string\",
             \"carrera\": \"string\",
             \"universidad\": \"string\",
             \"habilidades\": [],
             \"resumen_profesional\": \"string\"
           }";


        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;
        $response = Http::post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => 'application/pdf',
                                'data' => $base64File
                            ]
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
            ]
        ]);

        $data = $response->json();

        // Verificamos si existe la llave 'candidates'
        if ($response->successful() && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            $jsonString = $data['candidates'][0]['content']['parts'][0]['text'];
            $jsonString = str_replace(['```json', '```'], '', $jsonString);
            $datosCv = json_decode(trim($jsonString), true);

            $datosParaVista = [
                'mensaje' => 'CV procesado con éxito',
                'drive_id' => $archivoSubido->id,
                'datos_extraidos' => $datosCv
            ];

            return view('view-job.GeminiResponse', compact('datosParaVista'));
        }

        // SI FALLA: Vamos a ver qué respondió Google realmente
        dd([
            'error' => 'No se recibió la estructura esperada de Gemini',
            'status_http' => $response->status(),
            'respuesta_completa' => $data
        ]);



        // return "¡ÉXITO TOTAL! 🐦‍⬛ Archivo subido a tu Drive personal. ID: " . $archivoSubido->id;

    }
}
