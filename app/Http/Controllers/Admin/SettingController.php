<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['values' => Setting::values()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:60'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:300'],
            'hero_quote' => ['nullable', 'string', 'max:200'],
            'lynk_url' => ['nullable', 'url:http,https', 'max:255'],
            'threads_url' => ['nullable', 'url:http,https', 'max:255'],
            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
            'whatsapp_url' => ['nullable', 'url:http,https', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'founder_name' => ['nullable', 'string', 'max:80'],
            'founder_role' => ['nullable', 'string', 'max:120'],
            'founder_note' => ['nullable', 'string', 'max:1500'],
        ]);

        Setting::store($data);

        return back()->with('status', 'Pengaturan disimpan.');
    }
}
