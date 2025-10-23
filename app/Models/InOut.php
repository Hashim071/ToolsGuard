<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InOut extends Model
{
    use HasFactory;

    protected $table = 'in_outs';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'product_id',
        'type',
        'quantity',
        'is_return',
        'note',
        'transaction_date',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
