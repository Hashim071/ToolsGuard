<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'billed_name',
        'billed_address',
        'billed_email',
        'billed_phone',
        'from_name',
        'from_address',
        'from_email',
        'account_number',
        'bank_name',
        'payment_mode',
        'sub_total',
        'discount',
        'tax',
        'grand_total',
        'is_paid',
    ];
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
