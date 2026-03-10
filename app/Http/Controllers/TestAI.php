<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class TestAI extends Controller
{
    //
    public function test()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'HTTP-Referer' => env('APP_URL'), // optional
            'X-OpenRouter-Title' => 'My Laravel App', // optional
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'openai/gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'What is the meaning of life?'
                ]
            ]
        ]);

        $data = $response->json();
        $content = $data['choices'][0]['message']['content'];

        return $content;
    }

   public function uploadPDF(Request $request)
    {
        $request->validate([
            'pdfFile' => 'required|file|mimes:pdf'
        ]);

        

        $file = $request->file('pdfFile');

        $fileName = $file->getClientOriginalName();
        $base64File = base64_encode(file_get_contents($file->getRealPath()));

        $dataUrl = "data:application/pdf;base64," . $base64File;

        

            $messages = [
            [
                "role" => "user",
                "content" => [
                    [
                        "type" => "text",
                        "text" => "Please summarize the key points in this document."
                    ],
                    [
                        "type" => "file",
                        "file" => [
                            "filename" => $file->getClientOriginalName(),
                            "file_data" => $dataUrl
                        ]
                    ]
                ]
            ]
        ];

        $plugins = [
            [
                "id" => "file-parser",
                "pdf" => [
                    "engine" => "pdf-text" // defaults to OCR engine if not specified
                ]
            ]
        ];

        $payload = [
            "model" => "openai/gpt-4o-mini",
            "messages" => $messages,
            "plugins" => $plugins
        ];

        // 6️⃣ Send the request to OpenRouter API
        $response = Http::timeout(120)
        ->withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type'  => 'application/json'
        ])->post('https://openrouter.ai/api/v1/chat/completions', $payload);

        // 7️⃣ Get response
        $answer = $response->json();
        $answerText = $answer['choices'][0]['message']['content'];


        
        // 8️⃣ Return view with the summary
        
       
        return view('summarySection', compact('answerText'));
    }
}
