<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShareCrudLinks
{
    public function handle(Request $request, Closure $next)
    {
        // Define the links you want to share
        $links = [
            'products' => [
                'index'  => 'products.index',
                'create' => 'products.create',
                'store'  => 'products.store',
                'edit'   => 'products.edit',
                'update' => 'products.update',
                'destroy'=> 'products.destroy',
            ],
            'suppliers' => [
                'index'  => 'suppliers.index',
                'create' => 'suppliers.create',
                'store'  => 'suppliers.store',
                'edit'   => 'suppliers.edit',
                'update' => 'suppliers.update',
                'destroy'=> 'suppliers.destroy',
            ],
            'inventories' => [
                'index'  => 'inventories.index',
                'create' => 'inventories.create',
                'store'  => 'inventories.store',
                'edit'   => 'inventories.edit',
                'update' => 'inventories.update',
                'destroy'=> 'inventories.destroy',
            ],
        ];

        Inertia::share('crudLinks', $links);

        return $next($request);
    }
}