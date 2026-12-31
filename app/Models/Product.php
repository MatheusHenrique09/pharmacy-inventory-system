<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'manufacturer',
        'batch',
        'expiration_date',
        'quantity',
        'min_quantity',
        'price',
    ];

    protected $casts = [
        'expiration_date' => 'date',
    ];

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeExpired($query)
    {
        return $query->whereDate('expiration_date', '<', today());
    }

    public function scopeExpiringSoon($query)
    {
        return $query->whereDate('expiration_date', '>=', today())
            ->whereDate('expiration_date', '<=', today()->addDays(30));
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<', 'min_quantity');
    }

    public function validityLabel(): string
    {
        $days = (int) today()->diffInDays($this->expiration_date, false);
        $plural = fn (int $n, string $one, string $many) => $n.' '.($n === 1 ? $one : $many);

        if ($days < 0) {
            return 'Vencido há '.$plural(-$days, 'dia', 'dias');
        }
        if ($days === 0) {
            return 'Vence hoje';
        }
        if ($days <= 60) {
            return 'Vence em '.$plural($days, 'dia', 'dias');
        }

        $months = (int) today()->diffInMonths($this->expiration_date);

        return $months < 24
            ? 'Válido por '.$plural($months, 'mês', 'meses')
            : 'Válido por '.intdiv($months, 12).' anos';
    }

    public function isExpired(): bool
    {
        return $this->expiration_date->lt(today());
    }

    public function isExpiringSoon(): bool
    {
        return $this->expiration_date->between(today(), today()->addDays(30));
    }

    public function isLowStock(): bool
    {
        return $this->quantity < $this->min_quantity;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
