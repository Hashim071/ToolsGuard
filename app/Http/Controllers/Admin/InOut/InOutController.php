<?php

namespace App\Http\Controllers\Admin\InOut;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InOut;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class InOutController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }
        $perPage = $request->input('per_page', 10);

        $inouts = InOut::with(['user', 'product'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $products = Product::all();

        return view('admin.inout.all_inout', compact('inouts', 'products'));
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

    public function update(Request $request, InOut $inout)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
            'is_return' => 'sometimes|boolean',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Restore old quantity before updating
        if ($inout->type === 'in') {
            $product->quantity -= $inout->quantity;
        } else {
            $product->quantity += $inout->quantity;
        }

        if ($product->quantity < 0) $product->quantity = 0;

        // Save updated quantity
        if ($inout->type === 'in') {
            $product->quantity += $validated['quantity'];
        } else {
            $product->quantity -= $validated['quantity'];
        }

        if ($product->quantity < 0) {
            return redirect()->back()->with('error', 'Not enough stock to update ❌');
        }

        $product->save();

        // Update transaction
        $inout->update([
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'note' => $validated['note'] ?? null,
            'is_return' => $request->has('is_return') ? $validated['is_return'] : false,
        ]);

        return redirect()->back()->with('success', 'Transaction updated ✅');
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
    public function destroy(InOut $inout)
    {
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        $product = Product::findOrFail($inout->product_id);

        if ($inout->type === 'in') {
            $product->quantity -= $inout->quantity;
        } else {
            $product->quantity += $inout->quantity;
        }

        if ($product->quantity < 0) $product->quantity = 0;
        $product->save();

        $inout->delete();

        return redirect()->route('inout.index')->with('success', 'Transaction deleted and stock adjusted ✅');
    }
}
