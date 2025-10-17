<?php

namespace App\AiAgents;

use LarAgent\Agent;
use App\Models\Service;
use App\Models\Slot;
use App\Enums\SlotStatus;
use LarAgent\Attributes\Tool;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\AiAgents\Tools\RetrieveProductTool;

#[Agent(name: "BasicChatbotAssistant")]
class BasicChatbotAssistant {

    protected $history = 'file';

    protected $provider = 'ollama';

    protected $tools = [];

    public function instructions()
    {
        $products = Service::active()->get();
        return view('BasicChatbotAssistant.instructions', ['products' => $products])->render();
    }

    public function prompt($message)
    {
        // Stuur de prompt naar de lokale Ollama LLM
        $response = Http::post('http://localhost:11434/api/generate', [
            'model' => 'llama3',
            'prompt' => "Geef JSON van productspecificaties: $message",
        ]);

        $specs = json_decode($response->body(), true);

        if (!$specs) {
            return json_encode(['error' => 'LLM gaf geen geldige JSON terug']);
        }

        // 2. Gebruik RetrieveProductTool om producten te selecteren uit XML
        $tool = $this->tools()[0];
        $products = $tool->execute(['specifications' => $specs]);

        // 3. Return JSON-resultaat
        return json_encode($products, JSON_PRETTY_PRINT);
    }

    public function tools(): array {
        return [
            new RetrieveProductTool(),
        ];
    }
}
