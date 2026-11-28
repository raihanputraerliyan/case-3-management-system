<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'stock',
        'description',
    ];

    public function komentar(): HasMany
    {
        return $this->hasMany(Komentar::class);
    }

    public function scopeSearchProduct($query, $search)
    {
        $priceSearch = preg_replace('/^rp\s*/i', '', trim($search));
        $normalizedPrice = preg_match('/^[\d\s.,]+$/', $priceSearch)
            ? preg_replace('/[\s.,]/', '', $priceSearch)
            : null;

        $query->where(function ($query) use ($search, $normalizedPrice) {
            $query->where('name', 'like', '%'.$search.'%')
                ->orWhere('description', 'like', '%'.$search.'%')
                ->orWhere('price', 'like', '%'.$search.'%')
                ->orWhere('stock', 'like', '%'.$search.'%');

            if ($normalizedPrice !== null && $normalizedPrice !== '') {
                $query->orWhere('price', 'like', '%'.$normalizedPrice.'%');
            }
        });
    }
}
