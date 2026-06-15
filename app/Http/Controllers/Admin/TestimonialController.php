<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'partner_name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
        ]);

        $testimonial = Testimonial::create([
            'partner_name' => $request->partner_name,
            'role' => $request->role,
            'rating' => $request->rating,
            'content' => $request->content,
            'is_visible' => $request->boolean('is_visible', true),
        ]);

        AuditLog::log('CREATE_TESTIMONIAL', 'Created testimonial: ' . $testimonial->partner_name);

        return redirect('/admin?tab=testimonials')->with('success', 'Testimoni baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'partner_name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
        ]);

        $testimonial->update([
            'partner_name' => $request->partner_name,
            'role' => $request->role,
            'rating' => $request->rating,
            'content' => $request->content,
            'is_visible' => $request->boolean('is_visible'),
        ]);

        AuditLog::log('UPDATE_TESTIMONIAL', 'Updated testimonial: ' . $testimonial->partner_name);

        return redirect('/admin?tab=testimonials')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $name = $testimonial->partner_name;
        $testimonial->delete();

        AuditLog::log('DELETE_TESTIMONIAL', 'Deleted testimonial: ' . $name);

        return redirect('/admin?tab=testimonials')->with('success', 'Testimoni berhasil dihapus.');
    }

    public function toggle($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->is_visible = !$testimonial->is_visible;
        $testimonial->save();

        $status = $testimonial->is_visible ? 'visible' : 'hidden';
        AuditLog::log('TOGGLE_TESTIMONIAL', 'Toggled testimonial ' . $testimonial->partner_name . ' to ' . $status);

        return redirect('/admin?tab=testimonials')->with('success', 'Status testimoni berhasil diperbarui.');
    }
}
