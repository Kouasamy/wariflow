<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model de gestion des clients (PME / Particuliers).
 */
class Customer extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'postal_code', 'country', 'tax_id'
    ];

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }
}
