<?php

namespace App\Http\Controllers;

use App\Models\BusinessContext;
use Illuminate\Http\Request;

class BusinessContextController extends Controller
{
    public function edit()
    {
        $context = BusinessContext::first() ?? new BusinessContext();
        return view('context.edit', compact('context'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'business_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'menu' => 'nullable|string',
            'hours' => 'nullable|string',
            'location' => 'nullable|string',
            'extra_info' => 'nullable|string',
        ]);

        BusinessContext::updateOrCreate(['id' => 1], $data);

        return redirect()->route('context.edit')->with('success', 'Contexte mis à jour.');
    }
}
