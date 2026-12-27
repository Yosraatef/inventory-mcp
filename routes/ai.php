<?php

use Laravel\Mcp\Facades\Mcp;
use App\Mcp\Servers\InventoryServer;
// Mcp::web('/mcp/demo', \App\Mcp\Servers\PublicServer::class);



if (app()->environment('local', 'testing')) {
    Mcp::local('inventory', InventoryServer::class);
    Mcp::web('/mcp/inventory', InventoryServer::class);
}
