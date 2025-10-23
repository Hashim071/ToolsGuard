<?php

namespace App\Http\Controllers\Admin\Invoice;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('items')->latest()->paginate(10);
        return view('admin.invoices.all_invoice', compact('invoices'));
    }

    public function store(Request $request)
    {
        // ✅ ADDED COMPREHENSIVE VALIDATION
        $validated = $request->validate([
            // Invoice Info
            'invoice_no'     => 'required|string|max:255|unique:invoices,invoice_no',
            'invoice_date'   => 'required|date',
            'bank_name'      => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'payment_mode'   => 'required|string|in:Cash,Card,Bank',

            // Billed To
            'billed_name'    => 'required|string|max:255',
            'billed_email'   => 'nullable|email|max:255',
            'billed_phone'   => 'nullable|string|max:20',
            'billed_address' => 'nullable|string',

            // From
            'from_name'    => 'required|string|max:255',
            'from_email'   => 'nullable|email|max:255',
            'from_address' => 'nullable|string',

            // Invoice Items (Array Validation)
            'items'                 => 'required|array|min:1',
            'items.*.item_name'     => 'required|string|max:255',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.price'         => 'required|numeric|min:0',

            // Totals
            'discount' => 'nullable|numeric|min:0',
            'tax'      => 'nullable|numeric|min:0',
            'is_paid'  => 'required|boolean',
        ]);

        // Your existing logic is great, no changes needed here.
        DB::transaction(function () use ($request, $validated) {
            // Subtotal calculate
            $subTotal = 0;
            foreach ($validated['items'] as $item) {
                $subTotal += $item['quantity'] * $item['price'];
            }

            $discount = $validated['discount'] ?? 0;
            $tax      = $validated['tax'] ?? 0;

            $grandTotal = ($subTotal - $discount) + $tax;

            // Invoice create
            $invoice = Invoice::create([
                'invoice_no'     => $validated['invoice_no'],
                'invoice_date'   => $validated['invoice_date'],
                'billed_name'    => $validated['billed_name'],
                'billed_address' => $validated['billed_address'],
                'billed_email'   => $validated['billed_email'],
                'billed_phone'   => $validated['billed_phone'],
                'from_name'      => $validated['from_name'],
                'from_address'   => $validated['from_address'],
                'from_email'     => $validated['from_email'],
                'account_number' => $validated['account_number'],
                'bank_name'      => $validated['bank_name'],
                'payment_mode'   => $validated['payment_mode'],
                'is_paid'        => $validated['is_paid'],
                'sub_total'      => $subTotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'grand_total'    => $grandTotal,
            ]);

            // Items insert
            foreach ($validated['items'] as $item) {
                $amount = $item['quantity'] * $item['price'];

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_name'  => $item['item_name'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'amount'     => $amount,
                ]);
            }
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully!');
    }
    public function update(Request $request, $id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);

        $request->validate([
            'invoice_date'     => 'required|date',
            'billed_name'      => 'required|string|max:255',
            'billed_email'     => 'nullable|email',
            'from_name'        => 'required|string|max:255',
            'from_email'       => 'nullable|email',
            'account_number'   => 'nullable|string|max:50',
            'bank_name'        => 'nullable|string|max:100',
            'payment_mode'     => 'nullable|string',
            'is_paid'          => 'required|boolean',

            'discount'         => 'nullable|numeric|min:0',
            'tax'              => 'nullable|numeric|min:0',

            'items.*.item_name' => 'required|string',
            'items.*.quantity'  => 'required|integer|min:1',
            'items.*.price'     => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $invoice) {
            // Purane items delete
            $invoice->items()->delete();

            // Subtotal calculate
            $subTotal = 0;
            foreach ($request->items as $item) {
                $subTotal += $item['quantity'] * $item['price'];
            }

            $discount = $request->discount ?? 0;
            $tax      = $request->tax ?? 0;
            $grandTotal = ($subTotal - $discount) + $tax;

            // Invoice update
            $invoice->update([
                'invoice_date'   => $request->invoice_date,
                'billed_name'    => $request->billed_name,
                'billed_address' => $request->billed_address,
                'billed_email'   => $request->billed_email,
                'billed_phone'   => $request->billed_phone,
                'from_name'      => $request->from_name,
                'from_address'   => $request->from_address,
                'from_email'     => $request->from_email,
                'account_number' => $request->account_number,
                'bank_name'      => $request->bank_name,
                'payment_mode'   => $request->payment_mode,
                'is_paid'        => $request->is_paid,
                'sub_total'      => $subTotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'grand_total'    => $grandTotal,
            ]);

            // Naye items insert
            foreach ($request->items as $item) {
                $amount = $item['quantity'] * $item['price'];

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_name'  => $item['item_name'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'amount'     => $amount,
                ]);
            }
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully!');
    }
    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return view('admin.invoices.show_invoice', compact('invoice'));
    }

    public function download($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);

        // PDF banaye
        $pdf = Pdf::loadView('admin.invoices.show_invoice', compact('invoice'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('invoice-' . $invoice->invoice_no . '.pdf');
    }
    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully!');
    }
}
