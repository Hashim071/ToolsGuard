<?php

namespace App\Http\Controllers\Admin\Product;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $products = Product::with('category')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::all();
        return view('admin.products.all_products', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'retail_price' => 'nullable|numeric|min:0',
            'actual_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'action' => 'required|in:available,out_of_stock',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // ✅ Generate unique product code
        $lastProduct = Product::latest('id')->first();
        $nextNumber = $lastProduct ? $lastProduct->id + 1 : 1;
        $validated['code'] = 'TG#-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // ✅ Image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully ✅');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'retail_price' => 'nullable|numeric|min:0',
            'actual_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'action' => 'required|in:available,out_of_stock',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // ✅ Handle image update
        if ($request->hasFile('image')) {
            // Purani image delete karein
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully ✅');
    }
    public function export(Request $request)
    {
        $products = Product::with('category')->get();

        return response()->streamDownload(function () use ($products) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header row
            fputcsv($file, [
                'ID',
                'Code',
                'Name',
                'Category',
                'Retail Price',
                'Actual Price',
                'Quantity',
                'Status',
                'Action',
                'Image'
            ]);

            // Data rows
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
                    $product->image,
                ]);
            }

            fclose($file);
        }, 'products.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,txt',
        ]);

        try {
            $file = $request->file('import_file');

            // 1. Read the entire file content
            $content = file_get_contents($file->getRealPath());

            // 2. Convert the file encoding from UTF-16LE to UTF-8
            $content = mb_convert_encoding($content, 'UTF-8', 'UTF-16LE');

            // 3. Split the content into an array of lines
            $lines = explode(PHP_EOL, $content); // PHP_EOL handles different line endings

            if (count($lines) < 2) {
                return redirect()->route('products.index')->with('error', 'CSV file is empty or has no data rows.');
            }

            // 4. Get the header row and parse it using a TAB delimiter
            $header_row = array_shift($lines); // Get and remove the first line (header)
            $header = str_getcsv($header_row, "\t");
            $header = array_map(function ($h) {
                // Remove any BOM characters that might remain
                $h = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h);
                return strtolower(str_replace(' ', '_', trim($h)));
            }, $header);


            foreach ($lines as $line) {
                if (empty(trim($line))) continue;

                // 5. Parse the current row using a TAB delimiter
                $row = str_getcsv($line, "\t");

                if (count($header) !== count($row)) continue;

                $data = array_combine($header, $row);
                if (!$data) continue;

                $categoryName = !empty($data['category']) ? trim($data['category']) : 'Uncategorized';
                $category = Category::firstOrCreate(['name' => $categoryName]);

                $product = !empty($data['code']) ? Product::where('code', $data['code'])->first() : null;

                $productData = [
                    'name'           => $data['name'] ?? 'Unnamed Product',
                    'category_id'    => $category->id,
                    'retail_price'   => $data['retail_price'] ?? 0,
                    'actual_price'   => $data['actual_price'] ?? 0,
                    'quantity'       => $data['quantity'] ?? 0,
                    'status'         => isset($data['status']) && strtolower($data['status']) == 'inactive' ? 'inactive' : 'active',
                    'action'         => isset($data['action']) && strtolower(str_replace('_', ' ', $data['action'])) == 'out of stock' ? 'out_of_stock' : 'available',
                    'image'          => $data['image'] ?? null,
                ];

                if ($product) {
                    $product->update($productData);
                } else {
                    $productData['code'] = $data['code'] ?? 'TG#-' . uniqid();
                    Product::create($productData);
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'Failed to import file: ' . $e->getMessage());
        }

        return redirect()->route('products.index')->with('success', 'Products imported successfully ✅');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'product_ids'   => 'required|array',
            'product_ids.*' => 'exists:products,id', // Ensure all IDs are valid
        ]);

        $productIds = $request->input('product_ids');

        // Find all products to delete their images first
        $productsToDelete = Product::whereIn('id', $productIds)->get();

        foreach ($productsToDelete as $product) {
            // Delete image from storage if it exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
        }

        // Delete the product records from the database
        Product::whereIn('id', $productIds)->delete();

        return redirect()->route('products.index')->with('success', 'Selected products deleted successfully.');
    }
    public function destroy(Product $product)
    {
        // ✅ delete image too
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully ✅');
    }
}
