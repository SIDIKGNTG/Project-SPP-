<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Spp;
use Illuminate\Http\Request;

class SppController extends Controller
{
    public function index()
    {
        $spps = Spp::orderBy('year', 'desc')->paginate(10);
        return view('admin.spps.index', compact('spps'));
    }

    public function create()
    {
        return view('admin.spps.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'nominal' => 'required|integer|min:0',
        ]);

        Spp::create($validated);
        return redirect()->route('admin.spps.index')->with('success', 'SPP Record created successfully.');
    }

    public function edit(Spp $spp)
    {
        return view('admin.spps.edit', compact('spp'));
    }

    public function update(Request $request, Spp $spp)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'nominal' => 'required|integer|min:0',
        ]);

        $spp->update($validated);
        return redirect()->route('admin.spps.index')->with('success', 'SPP Record updated successfully.');
    }

    public function destroy(Spp $spp)
    {
        $spp->delete();
        return redirect()->route('admin.spps.index')->with('success', 'SPP Record deleted successfully.');
    }
}
