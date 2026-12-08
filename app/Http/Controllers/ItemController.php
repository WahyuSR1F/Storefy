<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
    ) {}

    /**
     * Display a listing of items.
     */
    public function index(Request $request): Response
    {
        $search = $request->get('search');
        $categoryId = $request->get('category_id');
        $page = (int) $request->get('page', 1);

        $items = $this->inventoryService->getItems($search, $categoryId, 20);
        $categories = Category::all();

        return Inertia::render('Items/Index', [
            'items' => $items,
            'categories' => $categories,
            'nextCode' => $this->nextItemCode(),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(): Response
    {
        return Inertia::render('Items/Create', [
            'categories' => Category::all(),
            'units' => Unit::query()->orderBy('name')->get(['id', 'name']),
            'nextCode' => $this->nextItemCode(),
        ]);
    }

    /**
     * Generate the next sequential item code.
     */
    private function nextItemCode(): string
    {
        $lastNumber = (int) Item::withTrashed()
            ->where('code', 'like', 'INV-%')
            ->selectRaw('MAX(CAST(SUBSTRING(code, 5) AS UNSIGNED)) as max_number')
            ->value('max_number');

        return sprintf('INV-%03d', $lastNumber + 1);
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(CreateItemRequest $request)
    {
        $data = $request->validated();
        $photo = $request->file('photo');

        $item = $this->inventoryService->create($data, $request->user(), $photo);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.')
            ->with('saved_item', [
                'code' => $item->code,
                'year' => $item->year,
                'name' => $item->name,
                'category' => $item->category?->name,
                'location' => $item->location,
            ]);
    }

    /**
     * Display the specified item.
     */
    public function show(Request $request, Item $item): Response
    {
        $item->load(['category', 'user', 'histories.user']);

        return Inertia::render('Items/Show', [
            'item' => $item,
        ]);
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Request $request, Item $item): Response
    {
        $item->load('category');
        $search = $request->get('search');
        $categoryId = $request->get('category_id');

        return Inertia::render('Items/Index', [
            'items' => $this->inventoryService->getItems($search, $categoryId, 20),
            'categories' => Category::all(),
            'units' => Unit::query()->orderBy('name')->get(['id', 'name']),
            'filters' => ['search' => $search, 'category_id' => $categoryId],
            'nextCode' => $this->nextItemCode(),
            'editItem' => $item,
        ]);
    }

    /**
     * Update the specified item in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();
        $photo = $request->file('photo');

        $this->inventoryService->update($item, $data, $request->user(), $photo);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Request $request, Item $item)
    {
        $this->inventoryService->delete($item, $request->user());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Restore a soft deleted item.
     */
    public function restore(Request $request, int $id)
    {
        $item = Item::withTrashed()->findOrFail($id);

        $this->inventoryService->restore($item, $request->user());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dipulihkan.');
    }
}
