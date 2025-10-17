<?php

namespace App\AiAgents\Tools;

use AshAllenDesign\LarAgent\Attributes\Tool;
use App\Models\Product;

class RetrieveProductTool
{
    #[Tool("FilterSpecificationsTool")]
    public function execute(int $productId, string $occurrances) {
        $product = Product::find($productId);
        if (!$product) {
            return "Service not found"; 
        }
        $slots = Slot::where('product_id', $productId)
            ->where('day', \Carbon\Carbon::parse($date))
            ->where('status', SlotStatus::Available)
            ->get();
            
        if ($slots) {
            return view('BasicChatbotAssistant.checkAvailability', [
                'service' => $service,
                'date' => $date,
                'slots' => $slots
            ])->render();
        } else {
            return "No available slots for " . $service->name . " at " . $date;
        }
    }
}