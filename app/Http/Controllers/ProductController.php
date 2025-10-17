<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AiAgents\BasicChatbotAssistant;

class ProductController extends Controller
{
    public function handlePrompt(Request $request)
    {
        $assistant = new BasicChatbotAssistant();
        $prompt = $request->input('prompt');

        // AI-agent genereert specificaties
        $specs = $assistant->prompt($prompt);

        // Execute RetrieveProductTool met gespecificeerde filters
        $products = $assistant->tools()[0]->execute(['specifications' => $specs]);

        // Stuur naar Blade via session
        return redirect('/chatbot')->with('products', $products);
    }
}