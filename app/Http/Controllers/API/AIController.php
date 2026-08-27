<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;


class AIController extends Controller
{
    public function summarize(Request $request)
    {
        // Validasi request
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|min:10',
        ]);


        // Kondisi jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors'  => $validator->errors()
            ], 422);
        }


        $text = $request->input('text');


        // Ambil API key dari .env
        $apiKey = config('services.gemini.api_key');


        // Prompt
        $prompt = "Ringkas teks berikut dalam 2-3 kalimat yang jelas:\n\n" . $text;


        // Model yang valid
        $model = "models/gemini-2.5-flash";


        // Request ke Gemini
        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post(
            "https://generativelanguage.googleapis.com/v1beta/{$model}:generateContent",
            [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $prompt]
                        ]
                    ]
                ]
            ]
        );


        // Kalau gagal
        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke Gemini API',
                'error' => $response->body()
            ], 500);
        }


        // Ambil hasil dari API
        $result = $response->json();


        $summary = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada respon dari AI';


        return response()->json([
            'success' => true,
            'summary' => $summary
        ]);
    }
}
