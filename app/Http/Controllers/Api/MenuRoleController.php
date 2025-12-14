<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuRole;
use Illuminate\Http\Request;

class MenuRoleController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role; // Mengambil role dari user yang terautentikasi
        $menuRoles = MenuRole::where('role', $role)->with('menu')->get();

        return response()->json($menuRoles);
    }
}