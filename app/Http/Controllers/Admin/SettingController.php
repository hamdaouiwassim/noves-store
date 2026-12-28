<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allAsMap();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'announcement_text' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'simulator_whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'working_hours' => ['nullable', 'string', 'max:120'],
            'website_url' => ['nullable', 'string', 'max:150'],
            'free_shipping_threshold' => ['required', 'integer', 'min:0'],
            'shipping_fee' => ['required', 'integer', 'min:0'],
        ]);

        Setting::setMany($validated);

        return redirect()->route('admin.settings.edit')->with('toast', 'تم حفظ إعدادات المتجر بنجاح');
    }
}
