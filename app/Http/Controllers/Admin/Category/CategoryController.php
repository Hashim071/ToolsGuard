<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $categories = Category::latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.category.all_category', compact('categories'));
    }

    // Store new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category added successfully ✅');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully ✅');
    }

    public function export(Request $request)
    {
        $categories = Category::all();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="categories.csv"',
        ];

        $callback = function () use ($categories) {
            $file = fopen('php://output', 'w');

            // ✅ Add BOM for Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV header
            fputcsv($file, ['ID', 'Name']);

            // CSV rows
            foreach ($categories as $category) {
                fputcsv($file, [$category->id, $category->name]);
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
            $header = fgetcsv($handle, 1000, ','); // Read header row

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Use first column as name if CSV has only one column
                $name = isset($row[1]) ? trim($row[1]) : trim($row[0]);

                if (!empty($name)) {
                    Category::updateOrCreate(
                        ['name' => $name], // match by name
                        ['name' => $name]  // insert/update
                    );
                }
            }

            fclose($handle);
        }

        return redirect()->route('categories.index')->with('success', 'Categories imported successfully ✅');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully ✅');
    }
}
