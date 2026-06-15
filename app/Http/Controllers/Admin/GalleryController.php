<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image_url' => 'required|string|max:255',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        $item = Gallery::create([
            'image_url' => $request->image_url,
            'title' => $request->title,
            'description' => $request->description,
            'is_visible' => true,
        ]);

        AuditLog::log('CREATE_GALLERY_ITEM', 'Uploaded gallery item: ' . $item->title);

        return redirect('/admin?tab=gallery')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'image_url' => 'required|string|max:255',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        $gallery->update([
            'image_url' => $request->image_url,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        AuditLog::log('UPDATE_GALLERY_ITEM', 'Updated gallery item: ' . $gallery->title);

        return redirect('/admin?tab=gallery')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $title = $gallery->title;
        $gallery->delete();

        AuditLog::log('DELETE_GALLERY_ITEM', 'Deleted gallery item: ' . $title);

        return redirect('/admin?tab=gallery')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
