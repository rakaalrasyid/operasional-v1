<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OfficeLocationController extends Controller
{
    public function edit(): View
    {
        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            $officeLocation = OfficeLocation::create([
                'name' => 'Kantor Utama',
                'latitude' => 0,
                'longitude' => 0,
                'radius' => 100,
            ]);
        }

        return view('admin.office-location.edit', compact('officeLocation'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'latitude' => [
                'required',
                'numeric',
            ],
            'longitude' => [
                'required',
                'numeric',
            ],
            'radius' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            OfficeLocation::create([
                'name' => $request->name,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius' => $request->radius,
            ]);
        } else {
            $officeLocation->update([
                'name' => $request->name,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius' => $request->radius,
            ]);
        }

        return redirect()->route('admin.office-location.edit')
            ->with('success', 'Lokasi kantor berhasil diperbarui.');
    }
}