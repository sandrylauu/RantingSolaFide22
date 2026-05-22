<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetItem extends Model
{
    protected $table = 'budget_items';
    
    protected $fillable = [
        'budget_category_id', 'code', 'name', 
        'budgeted', 'realized', 'year', 'description'
    ];
    
    public function category()
    {
        return $this->belongsTo(TransactionCategory::class, 'budget_category_id');
    }
    
    // Accessor untuk percentage
    public function getPercentageAttribute()
    {
        if ($this->budgeted > 0) {
            return round(($this->realized / $this->budgeted) * 100);
        }
        return 0;
    }
}