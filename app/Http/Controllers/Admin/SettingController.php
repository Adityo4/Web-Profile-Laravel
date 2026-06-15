<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function update(Request $request)
    {
        $fields = $request->validate([
            'whatsapp_number' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'ops_days' => 'required|string|max:255',
            'ops_hours' => 'required|string|max:255',
        ]);

        foreach ($fields as $key => $value) {
            Setting::set($key, $value);
        }

        AuditLog::log('UPDATE_SETTINGS', 'Updated company contact and operations settings');

        return redirect('/admin?tab=settings')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
