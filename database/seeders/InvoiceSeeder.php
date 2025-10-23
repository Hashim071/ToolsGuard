<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Items data
        $items = [
            ['item_name' => 'Logo', 'quantity' => 1, 'price' => 500],
            ['item_name' => 'Banner (2x6m)', 'quantity' => 2, 'price' => 45],
            ['item_name' => 'Poster (1x2m)', 'quantity' => 3, 'price' => 55],
        ];

        // ✅ Calculate subtotal
        $subTotal = 0;
        foreach ($items as &$item) {
            $item['amount'] = $item['quantity'] * $item['price'];
            $subTotal += $item['amount'];
        }

        // ✅ Example discount and tax
        $discount = 100;
        $tax = 50;

        // ✅ Grand total formula
        $grandTotal = ($subTotal - $discount) + $tax;

        // ✅ Create invoice
        $invoice = Invoice::create([
            'invoice_no'     => 'INV-0001',
            'invoice_date'   => now(),
            'billed_name'    => 'Studio Shodwe',
            'billed_address' => '123 Anywhere St., Any City',
            'billed_email'   => 'hello@reallygreatsite.com',
            'billed_phone'   => '03001234567',
            'from_name'      => 'Olivia Wilson',
            'from_address'   => '123 Anywhere St., Any City',
            'from_email'     => 'hello@reallygreatsite.com',

            // ✅ New fields
            'account_number' => '1234567890',
            'bank_name'      => 'UBL',
            'payment_mode'   => 'Cash',

            // ✅ Totals
            'sub_total'      => $subTotal,
            'discount'       => $discount,
            'tax'            => $tax,
            'grand_total'    => $grandTotal,

            'is_paid'        => true,
        ]);

        // ✅ Create invoice items
        foreach ($items as $item) {
            InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
        }
    }
}
