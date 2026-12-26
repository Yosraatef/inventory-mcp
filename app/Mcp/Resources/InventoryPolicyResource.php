<?php

namespace App\Mcp\Resources;

use Illuminate\Support\Facades\File;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Uri;
use Laravel\Mcp\Server\Resource;

#[Name('inventory_policy')]
#[Description('Provides inventory management rules and stock classification policies.')]
#[Uri('inventory://policies/stock-management')]
#[MimeType('text/markdown')]
class InventoryPolicyResource extends Resource
{
    public function handle(Request $request): Response
    {
        $content = File::get(
            resource_path('mcp/inventory-policy.md')
        );

        return Response::text($content);
    }
}
