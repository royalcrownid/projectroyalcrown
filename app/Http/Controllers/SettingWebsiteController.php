<?php

namespace App\Http\Controllers;

use App\Models\SettingWebsite;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SettingWebsiteController extends Controller
{
    public function index()
    {
        $setting = SettingWebsite::first() ?? new SettingWebsite();
        return view('admin.setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SettingWebsite::first();
        
        $request->validate([
            'site_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'favicon' => 'nullable|string',
            'logo' => 'nullable|string',
            'code' => 'nullable|string',
            'social_media' => 'nullable|array',
            'social_media.*.platform' => 'required|string|max:255',
            'social_media.*.url' => 'required|url',
        ]);

        $data = $request->only(['site_name', 'email', 'contact', 'location', 'code', 'social_media', 'favicon', 'logo']);

        // Ensure social_media is always an array
        if (!$request->has('social_media')) {
            $data['social_media'] = [];
        }

        // Save or Update
        try {
            if (!$setting) {
                SettingWebsite::create($data);
            } else {
                $setting->update($data);
            }
        } catch (\Exception $e) {
            Log::error('Setting Save Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to save settings: ' . $e->getMessage());
        }

        return redirect()->route('settings.index')->with('success', 'Website settings updated successfully.');
    }
}
