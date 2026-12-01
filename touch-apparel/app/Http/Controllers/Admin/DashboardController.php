<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'activeProducts' => Product::where('is_active', true)->count(),
            'featuredProducts' => Product::where('is_active', true)->where('is_featured', true)->count(),
            'totalCategories' => Category::count(),
            'totalMembers' => User::where('role', 'member')->count(),
            'pendingTestimonials' => Testimonial::where('status', 'pending')->count(),
            'approvedTestimonials' => Testimonial::where('status', 'approved')->count(),
            'lowStockProducts' => Product::query()
                ->where('is_active', true)
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->limit(5)
                ->get(),
            'recentMovements' => StockMovement::query()
                ->with('product')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
