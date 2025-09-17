<?php

namespace App\Http\Controllers;

use App\Models\StoreInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreInfoController extends Controller
{
    
    public function index()
    {
        // Get the first store info row (or create default)
        $storeInfo = StoreInfo::first() ?? new StoreInfo();

        return view('store-info.index', compact('storeInfo'));
    }
    public function update(Request $request)
    {
        $store = StoreInfo::firstOrNew();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'contact' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'social_link' => 'nullable|url|max:255',
            'bank_acc_no' => 'nullable|string|max:50',
            'bank_acc_name' => 'nullable|string|max:100',
            'bank_branch' => 'nullable|string|max:100',
            'bank_routing_no' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::delete('public/' . $store->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $store->fill($validated);
        $store->save();

        return redirect()->back()->with('success', 'Store info updated successfully.');
    }
}
