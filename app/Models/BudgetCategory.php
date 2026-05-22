<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetCategory extends Model
{
    use HasFactory;
    
    protected $fillable = ['code', 'name', 'type', 'parent_code', 'level'];
    
    public function items()
    {
        return $this->hasMany(BudgetItem::class);
    }
    
    public function children()
    {
        return $this->hasMany(BudgetCategory::class, 'parent_code', 'code');
    }
    
    public function parent()
    {
        return $this->belongsTo(BudgetCategory::class, 'parent_code', 'code');
    }
}