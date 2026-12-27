<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Customer extends Authenticatable
{
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** @return BelongsToMany<MenuItem, $this, CartItem> */
    public function cartItems(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'cartsitems', 'customer_id', 'item_id')
            ->using(CartItem::class)
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
