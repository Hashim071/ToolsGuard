<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\InOut;
use App\Models\Category; // ✅ Import Category
use Carbon\Carbon;


class ManagerDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $allProducts = Product::count();
        $products = Product::all();
        $categories = Category::all();

        $todayIn = InOut::where('type', 'in')
            ->whereDate('transaction_date', $today)
            ->sum('quantity');

        $todayOut = InOut::where('type', 'out')
            ->whereDate('transaction_date', $today)
            ->sum('quantity');

        $weeklyIn = InOut::where('type', 'in')
            ->whereBetween('transaction_date', [$weekStart, $weekEnd])
            ->sum('quantity');

        $weeklyOut = InOut::where('type', 'out')
            ->whereBetween('transaction_date', [$weekStart, $weekEnd])
            ->sum('quantity');

        // 🔹 Fetch recent 5 In records
        $recentInRecords = InOut::with(['user', 'product'])
            ->where('type', 'in')
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        // 🔹 Fetch recent 5 Out records
        $recentOutRecords = InOut::with(['user', 'product'])
            ->where('type', 'out')
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        // 🔹 Fetch recent 5 Return records
        $recentReturnRecords = InOut::with(['user', 'product'])
            ->where('type', 'in')   // return is also "in"
            ->where('is_return', true)
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        return view('manager.manager_dashboard', compact(
            'allProducts',
            'products',
            'categories',
            'todayIn',
            'todayOut',
            'weeklyIn',
            'weeklyOut',
            'recentInRecords',
            'recentOutRecords',
            'recentReturnRecords'
        ));
    }
}
