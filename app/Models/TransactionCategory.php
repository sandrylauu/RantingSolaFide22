<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionCategory extends Model
{
    protected $table = 'transaction_categories';
    
    protected $fillable = [
        'code', 'name', 'type', 'description', 'is_active', 'is_system'
    ];
    
    public function items()
    {
        return $this->hasMany(BudgetItem::class, 'budget_category_id');
    }
}