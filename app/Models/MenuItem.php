<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read CartItem $pivot
 */
#[Fillable(['name', 'description', 'price', 'section_id'])]
class MenuItem extends Model
{
    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    /** @return BelongsTo<Section, $this> */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /** @return BelongsToMany<Customer, $this, CartItem> */
    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'cartsitems', 'item_id', 'customer_id')
            ->using(CartItem::class)
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /** @return HasMany<OrderItem, $this> */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
