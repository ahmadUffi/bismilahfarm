<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::all();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(UpdateSettingRequest $request)
    {
        $data = $request->validated();
        unset($data['hero_image_file']);

        if ($request->hasFile('hero_image_file')) {
            $oldImage = Setting::get('hero_image');
            if ($oldImage && ! Str::startsWith($oldImage, ['http://', 'https://'])) {
                Storage::disk('public')->delete($oldImage);
            }

            $data['hero_image'] = $request->file('hero_image_file')->store('hero', 'public');
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::flushCache();

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
