<?php

namespace App\Http\Controllers\Manager\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class AllProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = Category::all(); // for add/edit forms
        return view('manager.products.all_products', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'retail_price' => 'required|numeric|min:0',
            'actual_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'action' => 'required|in:available,out_of_stock',
        ]);

        Product::create($validated);

        return redirect()->route('manager.products.index')->with('success', 'Product added successfully ✅');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'retail_price' => 'required|numeric|min:0',
            'actual_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'action' => 'required|in:available,out_of_stock',
        ]);

        $product->update($validated); // ✅ only validated fields

        return redirect()->route('manager.products.index')->with('success', 'Product updated successfully ✅');
    }


    public function export(Request $request)
    {
        $products = Product::with('category')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="products.csv"',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV Header
            fputcsv($file, ['ID', 'Code', 'Name', 'Category', 'Retail Price', 'Actual Price', 'Quantity', 'Status', 'Action']);

            // CSV Rows
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->code,
                    $product->name,
                    $product->category->name ?? '',
                    $product->retail_price,
                    $product->actual_price,
                    $product->quantity,
                    $product->status,
                    $product->action,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('import_file');

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ','); // skip header

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                // Skip empty rows
                if (empty(array_filter($row))) continue;

                // Get category ID from name
                $categoryName = trim($row[3] ?? '');
                $category = Category::firstOrCreate(['name' => $categoryName]);

                $quantity = isset($row[6]) ? intval($row[6]) : 0;

                Product::updateOrCreate(
                    ['code' => trim($row[1])], // match by code
                    [
                        'name' => isset($row[2]) ? trim($row[2]) : '',
                        'category_id' => $category->id,
                        'retail_price' => isset($row[4]) ? floatval($row[4]) : 0,
                        'actual_price' => isset($row[5]) ? floatval($row[5]) : 0,
                        'quantity' => $quantity,
                        'status' => isset($row[7]) ? (strtolower(trim($row[7])) == 'inactive' ? 'inactive' : 'active') : 'active',
                        'action' => isset($row[8]) ? (strtolower(trim($row[8])) == 'out of stock' ? 'out_of_stock' : 'available') : 'available',
                    ]
                );
            }

            fclose($handle);
        }

        return redirect()->route('manager.products.index')->with('success', 'Products imported successfully ✅');
    }
}
