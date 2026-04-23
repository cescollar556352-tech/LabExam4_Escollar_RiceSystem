<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->paginate(10);
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        return view('menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'type'          => 'required|string|max:100',
            'price_per_kilo'=> 'required|numeric|min:0.01',
            'stock_kg'      => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'is_available'  => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');
        Menu::create($validated);

        return redirect()->route('menus.index')->with('success', 'Rice product added successfully.');
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'type'          => 'required|string|max:100',
            'price_per_kilo'=> 'required|numeric|min:0.01',
            'stock_kg'      => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'is_available'  => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');
        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Rice product updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Rice product deleted.');
    }
}
