<?php


namespace App\Mcp\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;

final class ProductPageResponse
{
    public static function fromPaginator(
        LengthAwarePaginator $paginator
    ): ResponseFactory {
        return Response::structured([
            'products' => $paginator->getCollection()->toArray(),

            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ]);
    }
}
