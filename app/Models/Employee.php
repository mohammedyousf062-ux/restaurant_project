<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'role', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class Employee extends Authenticatable
{
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'employee_id');
    }
}
