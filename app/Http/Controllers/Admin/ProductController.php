<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'size_unit' => 'required|string|max:50',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
            'image_url' => 'required|string|max:255',
        ]);

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'price' => $request->price,
            'size_unit' => $request->size_unit,
            'description' => $request->description,
            'is_active' => $request->is_active,
            'image_url' => $request->image_url,
        ]);

        AuditLog::log('CREATE_PRODUCT', 'Created product: ' . $product->name);

        return redirect('/admin?tab=products')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'size_unit' => 'required|string|max:50',
            'description' => 'required|string',
            'is_active' => 'required|boolean',
            'image_url' => 'required|string|max:255',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'price' => $request->price,
            'size_unit' => $request->size_unit,
            'description' => $request->description,
            'is_active' => $request->is_active,
            'image_url' => $request->image_url,
        ]);

        AuditLog::log('UPDATE_PRODUCT', 'Updated product: ' . $product->name);

        return redirect('/admin?tab=products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        AuditLog::log('DELETE_PRODUCT', 'Deleted product: ' . $name);

        return redirect('/admin?tab=products')->with('success', 'Produk berhasil dihapus.');
    }
}
