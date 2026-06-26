<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::all();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(UpdateSettingRequest $request)
    {
        foreach ($request->validated() as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::flushCache();

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
