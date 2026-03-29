<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Representation Eloquent d'une Facture dans le systeme Multi-tenant.
 */
class Invoice extends Model
{
    protected $fillable = [
        'customer_id', 'number', 'status', 'issue_date', 'due_date', 'subtotal', 'tax_total', 'total', 'currency', 'notes'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Recalcule et met a jour les totaux globaux de la facture 
     * en fonction du cumul des lignes d'articles.
     */
    public function calculateTotals()
    {
        $this->subtotal = $this->items()->sum('total');
        $this->tax_total = $this->subtotal * 0.20; // 20% TVA
        $this->total = $this->subtotal + $this->tax_total;
        $this->saveQuietly();
    }
}
