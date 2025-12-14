<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuRole;
use Illuminate\Http\Request;

class MenuRoleController extends Controller
{
    public function index()
    {
        $menuRoles = MenuRole::with('menu')->latest()->paginate(10);
        return view('menu-roles.index', compact('menuRoles'))->with('i', (request()->input('page', 1) - 1) * 10);
    }

    public function create()
    {
        $menus = Menu::all();
        // Define roles, you might want to get this from a specific table in the future
        $roles = ['ADMIN', 'USER'];
        return view('menu-roles.create', compact('menus', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'role' => 'required|string',
            'can_create' => 'boolean',
            'can_read' => 'boolean',
            'can_update' => 'boolean',
            'can_delete' => 'boolean',
        ]);

        $data = $request->all();
        $data['can_create'] = $request->has('can_create');
        $data['can_read'] = $request->has('can_read');
        $data['can_update'] = $request->has('can_update');
        $data['can_delete'] = $request->has('can_delete');

        MenuRole::create($data);

        return redirect()->route('menu-roles.index')->with('success', 'Menu Role created successfully.');
    }
    public function show(MenuRole $menuRole)
    {
        return view('menu-roles.show', compact('menuRole'));
    }

    public function edit(MenuRole $menuRole)
    {
        $menus = Menu::all();
        $roles = ['ADMIN', 'USER'];
        return view('menu-roles.edit', compact('menuRole', 'menus', 'roles'));
    }

    public function update(Request $request, MenuRole $menuRole)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'role' => 'required|string',
            'can_create' => 'boolean',
            'can_read' => 'boolean',
            'can_update' => 'boolean',
            'can_delete' => 'boolean',
        ]);

        $data = $request->all();
        $data['can_create'] = $request->has('can_create');
        $data['can_read'] = $request->has('can_read');
        $data['can_update'] = $request->has('can_update');
        $data['can_delete'] = $request->has('can_delete');

        $menuRole->update($data);

        return redirect()->route('menu-roles.index')->with('success', 'Menu Role updated successfully');
    }

    public function destroy(MenuRole $menuRole)
    {
        $menuRole->delete();
        return redirect()->route('menu-roles.index')->with('success', 'Menu Role deleted successfully');
    }
}