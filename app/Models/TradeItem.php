<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeItem extends Model
{
    /** @use HasFactory<\Database\Factories\TradeItemFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'trade_id',
        'offered_by',
        'item_id',
        'quantity',
    ];

    /**
     * Get the trade this item belongs to.
     */
    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }

    /**
     * Get the user that offered this item.
     */
    public function offeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offered_by');
    }

    /**
     * Get the item being traded.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
