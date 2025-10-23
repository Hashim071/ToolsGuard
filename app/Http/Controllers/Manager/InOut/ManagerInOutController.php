<?php

namespace App\Http\Controllers\Manager\InOut;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InOut;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ManagerInOutController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        $inouts = InOut::with(['user', 'product'])->latest()->paginate(10);
        $products = Product::all();

        return view('manager.inout.all_inout', compact('inouts', 'products'));
    }

    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['type'] = 'in';
        $validated['is_return'] = $request->has('is_return');
        $validated['transaction_date'] = now();

        $product = Product::findOrFail($validated['product_id']);

        // ✅ Add quantity to product
        $product->quantity += $validated['quantity'];
        $product->save();

        InOut::create($validated);

        return redirect()->back()->with('success', 'In transaction added ✅');
    }

    public function storeOut(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['type'] = 'out';
        $validated['is_return'] = false; // out transaction is never a return
        $validated['transaction_date'] = now();

        $product = Product::findOrFail($validated['product_id']);

        // ✅ Check stock before removing
        if ($product->quantity < $validated['quantity']) {
            return redirect()->back()->with('error', 'Not enough stock to remove ❌');
        }

        $product->quantity -= $validated['quantity'];
        $product->save();

        InOut::create($validated);

        return redirect()->back()->with('success', 'Out transaction added ✅');
    }

    public function export(Request $request)
    {
        $inouts = InOut::with(['user', 'product'])->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inout_transactions.csv"',
        ];

        $callback = function () use ($inouts) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8 (fix Excel character issues)
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV Header
            fputcsv($file, [
                'ID',
                'User',
                'Product',
                'Type',
                'Quantity',
                'Is Return',
                'Note',
                'Transaction Date',
            ]);

            foreach ($inouts as $inout) {
                fputcsv($file, [
                    $inout->id,
                    $inout->user->name ?? 'N/A',
                    $inout->product->code ?? 'N/A',
                    ucfirst($inout->type),
                    $inout->quantity,
                    $inout->is_return ? 'Yes' : 'No',
                    $inout->note,
                    $inout->transaction_date,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
