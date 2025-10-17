<?php

namespace App\AiAgents\Tools;

use AshAllenDesign\LarAgent\Attributes\Tool;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class RetrieveProductTool
{
    #[Tool("RetrieveProduct")]
    public function execute(array $parameters): array
    {
        // Haal XML van Remondis op
        $url = 'https://www.remondis-shop.nl/store-api/product-export/SWPED3JNENV2UZBRDNRVZTJROQ/merchant-center.xml';
        $xmlString = file_get_contents($url);

        if (!$xmlString) {
            return ['error' => 'Kon XML niet ophalen'];
        }

        // Parse XML
        $xml = simplexml_load_string($xmlString, "SimpleXMLElement", LIBXML_NOCDATA);
        if (!$xml) {
            return ['error' => 'Ongeldige XML'];
        }

        $namespaces = $xml->getNamespaces(true); // 'g' namespace

        $items = $xml->channel->item;
        $filtered = [];

        // Haal filterparameters uit $parameters
        $specs = $parameters['specifications'] ?? [];

        foreach ($items as $item) {
            $g = $item->children($namespaces['g']);

            $product = [
                'id' => (string)$g->id,
                'title' => (string)$item->title,
                'description' => (string)$item->description,
                'price' => (float)$g->price,
                'availability' => (string)$g->availability,
                'brand' => (string)$g->brand,
                'link' => (string)$item->link,
                'image' => (string)$g->image_link,
            ];

            // Filter logica
            $matches = true;

            if (isset($specs['max_price'])) {
                $matches = $matches && ($product['price'] <= (float)$specs['max_price']);
            }
            if (isset($specs['availability'])) {
                $matches = $matches && (strtolower($product['availability']) === strtolower($specs['availability']));
            }
            if (isset($specs['brand'])) {
                $matches = $matches && (stripos($product['brand'], $specs['brand']) !== false);
            }
            if (isset($specs['title_keyword'])) {
                $matches = $matches && (stripos($product['title'], $specs['title_keyword']) !== false);
            }

            if ($matches) {
                $filtered[] = $product;
            }
        }

        return $filtered;
    }
}