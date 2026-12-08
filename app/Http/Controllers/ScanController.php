<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Inertia\Inertia;
use Inertia\Response;

class ScanController extends Controller
{
    public function index(): Response
    {
        $items = Item::query()
            ->with('category:id,name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get(['id', 'code', 'year', 'name', 'category_id', 'location', 'quantity', 'unit', 'condition']);

        return Inertia::render('Scan/Index', [
            'items' => $items,
        ]);
    }
}
