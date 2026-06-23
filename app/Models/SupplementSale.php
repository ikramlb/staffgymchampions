<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplementSale extends Model
{
    protected $fillable = [
        'user_id', 'product', 'scoops',
        'price_per_scoop', 'total', 'sale_date', 'notes'
    ];

    protected $casts = [
        'sale_date'       => 'date',
        'price_per_scoop' => 'decimal:2',
        'total'           => 'decimal:2',
    ];

    public function staff() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getProductLabelAttribute(): string {
        return match($this->product) {
            'preworkout' => 'Pre-Workout',
            'creatine'   => 'Creatine',
            'whey'       => 'Whey',
            'protein'    => 'Protein',
            default      => ucfirst($this->product),
        };
    }

    // Scopes
    public function scopeByStaff($q, $id)    { return $q->where('user_id', $id); }
    public function scopeToday($q)            { return $q->whereDate('sale_date', today()); }
    public function scopeThisMonth($q)        { return $q->whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year); }
}