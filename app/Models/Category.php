<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'budget_item_code',
        'transaction_type',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgetCategory()
    {
        return $this->belongsTo(TransactionCategory::class, 'budget_item_code', 'code');
    }

    public function scopeForTransactionType($query, string $type)
    {
        return $query->where(function ($q) use ($type) {
            $q->where('transaction_type', $type)->orWhereNull('transaction_type');
        });
    }
}
