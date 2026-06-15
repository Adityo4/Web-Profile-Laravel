<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withTrashed()->get();
        $productsCount = Product::count();

        return view('admin.categories', compact('categories', 'productsCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|string|max:255',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image_url' => $request->image_url,
        ]);

        AuditLog::log('CREATE_CATEGORY', 'Created category: ' . $category->name);

        return redirect('/admin/categories')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image_url' => $request->image_url,
        ]);

        AuditLog::log('UPDATE_CATEGORY', 'Updated category: ' . $category->name);

        return redirect('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $name = $category->name;
        
        // Force delete or soft delete? Soft delete is standard, but if we delete it here, it will be soft-deleted.
        // Wait, if we soft-delete it, does toggle also do it? Yes. Let's make destroy force delete it, or soft-delete.
        // Since schema has deleted_at, soft-delete is standard. Let's do $category->delete() which is soft delete.
        $category->delete();

        AuditLog::log('DELETE_CATEGORY', 'Deleted category: ' . $name);

        return redirect('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function toggle($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        
        if ($category->trashed()) {
            $category->restore();
            $status = 'aktif';
        } else {
            $category->delete();
            $status = 'nonaktif';
        }

        AuditLog::log('TOGGLE_CATEGORY', 'Toggled category ' . $category->name . ' to ' . $status);

        return redirect('/admin/categories')->with('success', 'Status kategori berhasil diperbarui.');
    }
}
