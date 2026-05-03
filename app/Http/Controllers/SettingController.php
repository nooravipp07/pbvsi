<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function kta()
    {
        $settings = Setting::where('group', 'kta')->get()->pluck('value', 'key');
        return view('setting.kta', compact('settings'));
    }

    public function updateKta(Request $request)
    {
        $request->validate([
            'nama_ketua' => 'nullable|string|max:100',
            'jabatan_ketua' => 'nullable|string|max:100',
            'cap_pengcab' => 'nullable|image|max:1024',
            'ttd_ketua' => 'nullable|image|max:1024',
            'logo_pengcab' => 'nullable|image|max:1024',
        ]);

        // Text settings
        if ($request->has('nama_ketua')) {
            Setting::setValue('nama_ketua', $request->nama_ketua);
        }
        if ($request->has('jabatan_ketua')) {
            Setting::setValue('jabatan_ketua', $request->jabatan_ketua);
        }

        // Image settings
        $imageFields = ['cap_pengcab', 'ttd_ketua', 'logo_pengcab'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                $oldPath = Setting::getValue($field);
                if ($oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
                
                $path = $request->file($field)->store('settings', 'public');
                Setting::setValue($field, $path, 'image');
            }
        }

        return back()->with('success', 'Pengaturan KTA berhasil diperbarui.');
    }
}
