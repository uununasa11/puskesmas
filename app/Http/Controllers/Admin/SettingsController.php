<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'latitude'  => Setting::get('puskesmas_latitude', ''),
            'longitude' => Setting::get('puskesmas_longitude', ''),
            'radius'    => Setting::get('puskesmas_checkin_radius', '200'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius'    => 'required|integer|min:50|max:10000',
        ]);

        Setting::set('puskesmas_latitude', $request->latitude);
        Setting::set('puskesmas_longitude', $request->longitude);
        Setting::set('puskesmas_checkin_radius', $request->radius);

        return back()->with('success', 'Lokasi Puskesmas berhasil disimpan.');
    }
}
