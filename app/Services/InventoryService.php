<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemHistory;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class InventoryService
{
    public function __construct(
        protected PhotoService $photoService,
    ) {}

    /**
     * Get all items with search and pagination.
     */
    public function getItems(?string $search = null, ?int $categoryId = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = Item::query()
            ->with(['category', 'user'])
            ->active();

        if ($search) {
            $query->search($search);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get single item with relationships.
     */
    public function getItem(int $id): ?Item
    {
        return Item::with(['category', 'user', 'histories.user'])->findOrFail($id);
    }

    /**
     * Create a new item with optional photo.
     */
    public function create(array $data, User $user, ?UploadedFile $photo = null): Item
    {
        // Upload photo if provided
        if ($photo) {
            $data['photo_path'] = $this->photoService->upload($photo);
        }

        $data['user_id'] = $user->id;

        $item = Item::create($data);

        // Record creation in audit trail
        $this->recordCreation($item, $user);

        return $item;
    }

    /**
     * Update an existing item with optional photo.
     */
    public function update(Item $item, array $data, User $user, ?UploadedFile $photo = null): Item
    {
        $oldData = $item->only(['name', 'category_id', 'quantity', 'condition', 'location', 'description']);

        // Upload new photo if provided
        if ($photo) {
            // Delete old photo if exists
            if ($item->photo_path) {
                $this->photoService->delete($item->photo_path);
            }
            $data['photo_path'] = $this->photoService->upload($photo);
        }

        $item->update($data);

        // Record changes in audit trail
        $this->recordChanges($item, $oldData, $user);

        return $item;
    }

    /**
     * Soft delete an item.
     */
    public function delete(Item $item, User $user): bool
    {
        $item->delete();

        // Record deletion in audit trail
        $this->recordDeletion($item, $user);

        return true;
    }

    /**
     * Restore a soft deleted item.
     */
    public function restore(Item $item, User $user): bool
    {
        $item->restore();

        // Record restoration in audit trail
        $this->recordRestoration($item, $user);

        return true;
    }

    /**
     * Get dashboard statistics.
     */
    public function getDashboardStats(): array
    {
        return [
            'total_items' => Item::active()->count(),
            'total_quantity' => Item::active()->sum('quantity'),
            'by_category' => Item::active()
                ->selectRaw('category_id, COUNT(*) as count, SUM(quantity) as total_quantity')
                ->with('category')
                ->groupBy('category_id')
                ->get(),
            'last_updated' => Item::active()->max('updated_at'),
            'recent_items' => Item::active()
                ->with('category')
                ->latest()
                ->limit(6)
                ->get(),
        ];
    }

    /**
     * Get all items for export.
     */
    public function getAllItems(): array
    {
        return Item::with(['category', 'user'])->active()->get()->toArray();
    }

    /**
     * Record item creation in audit trail.
     */
    protected function recordCreation(Item $item, User $user): void
    {
        $fields = ['name', 'category_id', 'quantity', 'condition', 'location', 'description'];

        foreach ($fields as $field) {
            if ($item->{$field}) {
                ItemHistory::create([
                    'item_id' => $item->id,
                    'field' => $field,
                    'old_value' => null,
                    'new_value' => $item->{$field},
                    'user_id' => $user->id,
                ]);
            }
        }
    }

    /**
     * Record item changes in audit trail.
     */
    protected function recordChanges(Item $item, array $oldData, User $user): void
    {
        foreach ($oldData as $field => $oldValue) {
            $newValue = $item->{$field};

            if ($oldValue != $newValue) {
                ItemHistory::create([
                    'item_id' => $item->id,
                    'field' => $field,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                    'user_id' => $user->id,
                ]);
            }
        }
    }

    /**
     * Record item deletion in audit trail.
     */
    protected function recordDeletion(Item $item, User $user): void
    {
        ItemHistory::create([
            'item_id' => $item->id,
            'field' => 'deleted_at',
            'old_value' => null,
            'new_value' => now()->toDateTimeString(),
            'user_id' => $user->id,
        ]);
    }

    /**
     * Record item restoration in audit trail.
     */
    protected function recordRestoration(Item $item, User $user): void
    {
        ItemHistory::create([
            'item_id' => $item->id,
            'field' => 'deleted_at',
            'old_value' => 'soft deleted',
            'new_value' => 'restored',
            'user_id' => $user->id,
        ]);
    }
}
