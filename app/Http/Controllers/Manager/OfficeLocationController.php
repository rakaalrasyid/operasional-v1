<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    public function edit()
    {
        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            $officeLocation = OfficeLocation::create([
                'name' => 'Lokasi Kantor Utama',
                'latitude' => 0,
                'longitude' => 0,
                'radius' => 100,
            ]);
        }

        return view('manager.office-location.edit', compact('officeLocation'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer|min:1',
        ]);

        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            $officeLocation = new OfficeLocation();
        }

        $officeLocation->name = $request->name;
        $officeLocation->latitude = $request->latitude;
        $officeLocation->longitude = $request->longitude;
        $officeLocation->radius = $request->radius;
        $officeLocation->save();

        return redirect()->route('manager.office-location.edit')
            ->with('success', 'Lokasi kantor berhasil diperbarui.');
    }
}