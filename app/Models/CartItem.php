<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $quantity
 */
class CartItem extends Pivot
{
    protected $table = 'cartsitems';

    public $incrementing = true;

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }
}
