<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('analyze_inventory')]
#[Description('Generates instructions for analyzing inventory and identifying low-stock products.')]
class AnalyzeInventoryPrompt extends Prompt
{
    public function arguments(): array
    {
        return [
            new Argument(
                name: 'language',
                description: 'Report language: en or ar.',
                required: true,
            ),

            new Argument(
                name: 'focus',
                description: 'Analysis focus: all or low_stock.',
                required: false,
            ),
        ];
    }

    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'language' => ['required', 'in:en,ar'],
            'focus' => ['sometimes', 'in:all,low_stock'],
        ]);

        $language = $validated['language'] === 'ar'
            ? 'Arabic'
            : 'English';

        $focus = $validated['focus'] ?? 'all';

        $tool = $focus === 'low_stock'
            ? 'get_low_stock_products'
            : 'get_products';

        $prompt = <<<PROMPT
        Act as an inventory analyst.

        Use the {$tool} tool to retrieve inventory data.

        Read the inventory management policy resource:
        inventory://policies/stock-management

        Prepare a report in {$language} containing:
        1. Product names and available stock.
        2. Low-stock and out-of-stock products.
        3. Relevant restocking recommendations.
        4. A concise executive summary.

        Retrieve additional pages if needed.
        Clearly state any limitations in the available data.
        Do not invent inventory information or modify stock.
        PROMPT;

        return Response::text($prompt);
    }
}
