<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class ChatApp extends Component
{

    public $prompt;

    public function render()
    {
        return view('livewire.chat-app');
    }

    public $answer;

    public function submit(){
        set_time_limit(120);
            $this->validate([
                "prompt" => "required"
            ]);

            $response = Http::withHeaders([
                "Content-Type" => "application/json"
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=".env('GEMINI_API_KEY'),
             ["contents" => [
                    [
                        "parts" => [
                            ["text" => $this->prompt]
                        ]
                    ]
                ]
            ]);



            if (!$response->successful()) {
        throw new \RuntimeException('Gemini API error');
    }

    $this->answer =
        $response->json()['candidates'][0]['content']['parts'][0]['text']
        ?? null;

}


}



