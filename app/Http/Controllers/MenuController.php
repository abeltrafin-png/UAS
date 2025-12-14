<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuRole;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('parent')->get();
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $menus = Menu::all();
        $menuRoles = MenuRole::all(); // 🔥 ambil dari tabel menu_roles
        return view('menus.create', compact('menus', 'menuRoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
        ]);

        Menu::create($request->only('name', 'url', 'parent_id'));

        return redirect()->route('menus.index')
            ->with('success', 'Menu created successfully.');
    }

    public function edit(Menu $menu)
    {
        $menus = Menu::where('id', '!=', $menu->id)->get();
        return view('menus.edit', compact('menu', 'menus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
        ]);

        $menu->update($request->only('name', 'url', 'parent_id'));

        return redirect()->route('menus.index')
            ->with('success', 'Menu updated successfully');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Menu deleted successfully');
    }
}