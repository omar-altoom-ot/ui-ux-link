<?php

namespace App\Http\Controllers\Admin;

use App\Models\StoreSetting;
use Illuminate\Http\Request;

class AdminSettingController extends AdminController
{
    public function index()
    {
        return $this->page('admin.settings', ['settings' => StoreSetting::values()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:190'],
            'support_hours' => ['nullable', 'string', 'max:120'],
            'announcement' => ['nullable', 'string', 'max:190'],
            'currency' => ['required', 'string', 'size:3', 'alpha'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:9999'],
            'free_delivery_threshold' => ['required', 'numeric', 'min:0', 'max:999999'],
            'order_prefix' => ['required', 'string', 'max:10', 'alpha_num'],
        ]);

        StoreSetting::putMany($data);

        return response()->json($this->savedData('Store settings saved.'));
    }
}
