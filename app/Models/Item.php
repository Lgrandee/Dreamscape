<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'rarity',
        'power',
        'speed',
        'durability',
        'magic_property',
        'required_level',
    ];

    /**
     * Get the inventories that own this item.
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get the trade items for this item.
     */
    public function tradeItems(): HasMany
    {
        return $this->hasMany(TradeItem::class);
    }
}
