<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Gallery;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'overview');
        $categories = Category::all();
        $productsCount = Product::count();
        
        $products = [];
        $galleryItems = [];
        $testimonials = [];
        $auditLogs = [];
        $catChartLabels = [];
        $catChartCounts = [];

        if ($tab === 'overview') {
            $categoriesWithCount = Category::withCount('products')->get();
            $catChartLabels = $categoriesWithCount->pluck('name')->toArray();
            $catChartCounts = $categoriesWithCount->pluck('products_count')->toArray();
        } elseif ($tab === 'products') {
            $productsQuery = Product::with('category');
            if ($request->filled('category')) {
                $productsQuery->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }
            if ($request->filled('search')) {
                $productsQuery->where('name', 'like', '%' . $request->search . '%');
            }
            $products = $productsQuery->get();
        } elseif ($tab === 'gallery') {
            $galleryItems = Gallery::orderBy('created_at', 'desc')->get();
        } elseif ($tab === 'testimonials') {
            $testimonials = Testimonial::all();
        } elseif ($tab === 'logs') {
            $auditLogs = AuditLog::orderBy('id', 'desc')->get();
        }

        return view('admin.dashboard', compact(
            'tab',
            'categories',
            'productsCount',
            'products',
            'galleryItems',
            'testimonials',
            'auditLogs',
            'catChartLabels',
            'catChartCounts'
        ));
    }

    public function updateAccount(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        AuditLog::log('UPDATE_ACCOUNT', 'Updated admin profile credentials');

        return redirect('/admin?tab=account')->with('success', 'Profil akun berhasil diperbarui.');
    }
}
