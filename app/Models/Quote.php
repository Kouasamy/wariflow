<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Representation Eloquent d'un Devis.
 */
class Quote extends Model
{
    protected $fillable = [
        'customer_id', 'number', 'status', 'issue_date', 'expiry_date', 'subtotal', 'tax_total', 'total', 'currency', 'notes'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    /**
     * Recalcule les totaux du devis (Sous-total, TVA, Total TTC).
     */
    public function calculateTotals()
    {
        $this->subtotal = $this->items()->sum('total');
        $this->tax_total = $this->subtotal * 0.20; // 20% TVA
        $this->total = $this->subtotal + $this->tax_total;
        $this->saveQuietly();
    }
}
