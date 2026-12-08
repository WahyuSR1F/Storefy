<?php

namespace App\Models;

use Database\Factories\ItemHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemHistory extends Model
{
    /** @use HasFactory<ItemHistoryFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'field',
        'old_value',
        'new_value',
        'user_id',
    ];

    /**
     * Get the item that owns the history.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the user that made the change.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted change description.
     */
    public function getChangeDescriptionAttribute(): string
    {
        return "{$this->field}: {$this->old_value} → {$this->new_value}";
    }
}
