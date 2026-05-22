<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    // Field yang boleh diisi mass assignment
    protected $fillable = [
        'category_id',
        'user_id',
        'description',
        'amount',
        'type',
        'status',
        'approved_by',
        'transaction_date'
    ];
    
    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    // Relasi ke user pembuat
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relasi ke approver (superadmin yang approve)
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}