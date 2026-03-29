<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model representant un produit ou service vendable.
 */
class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'currency', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function quoteItems()
    {
        return $this->hasMany(QuoteItem::class);
    }
}
