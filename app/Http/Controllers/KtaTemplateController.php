<?php

namespace App\Http\Controllers;

use App\Models\KtaTemplate;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KtaTemplateController extends Controller
{
    public function index()
    {
        $templates = KtaTemplate::query()->latest()->paginate(12);
        $active = KtaTemplate::activeAll();
        return view('kta_templates.index', compact('templates', 'active'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $template = KtaTemplate::create([
            'name' => $data['name'],
            'is_active' => false,
            'paper_width_mm' => '85.6',
            'paper_height_mm' => '54',
            'front' => [
                'bg_path' => null,
                'elements' => [],
            ],
            'back' => [
                'bg_path' => null,
                'elements' => [],
            ],
        ]);

        return redirect()->route('kta-templates.builder', $template)->with('success', 'Template berhasil dibuat. Silakan atur layout-nya.');
    }

    public function destroy(KtaTemplate $ktaTemplate)
    {
        $frontBg = data_get($ktaTemplate->front, 'bg_path');
        $backBg = data_get($ktaTemplate->back, 'bg_path');
        if ($frontBg) Storage::disk('public')->delete($frontBg);
        if ($backBg) Storage::disk('public')->delete($backBg);

        $ktaTemplate->delete();
        return back()->with('success', 'Template dihapus.');
    }

    public function setActive(KtaTemplate $ktaTemplate)
    {
        $ktaTemplate->update(['is_active' => !$ktaTemplate->is_active]);
        return back()->with('success', $ktaTemplate->is_active ? 'Template diaktifkan.' : 'Template dinonaktifkan.');
    }

    public function builder(KtaTemplate $ktaTemplate)
    {
        return view('kta_templates.builder', [
            'template' => $ktaTemplate,
            'settings' => Setting::where('group', 'kta')->pluck('value', 'key'),
        ]);
    }

    public function saveBuilder(Request $request, KtaTemplate $ktaTemplate)
    {
        $payload = $request->validate([
            'paper_width_mm' => 'required|numeric|min:50|max:200',
            'paper_height_mm' => 'required|numeric|min:30|max:120',
            'front' => 'required|array',
            'front.elements' => 'nullable|array',
            'front.bg_path' => 'nullable|string',
            'back' => 'required|array',
            'back.elements' => 'nullable|array',
            'back.bg_path' => 'nullable|string',
        ]);

        $ktaTemplate->update([
            'paper_width_mm' => (string) $payload['paper_width_mm'],
            'paper_height_mm' => (string) $payload['paper_height_mm'],
            'front' => $payload['front'],
            'back' => $payload['back'],
        ]);

        return response()->json(['ok' => true]);
    }

    public function uploadBackground(Request $request, KtaTemplate $ktaTemplate)
    {
        $data = $request->validate([
            'side' => 'required|in:front,back',
            'image' => 'required|image|max:4096',
        ]);

        $side = $data['side'];
        $current = $ktaTemplate->{$side} ?? [];
        $old = data_get($current, 'bg_path');
        if ($old) Storage::disk('public')->delete($old);

        $path = $request->file('image')->store('kta-templates', 'public');
        $current['bg_path'] = $path;

        $ktaTemplate->update([$side => $current]);

        return back()->with('success', 'Background berhasil diupload.');
    }
}

