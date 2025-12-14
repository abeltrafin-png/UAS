<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class BulkDeleteController extends Controller
{
    public function delete(Request $request, $module)
    {
        if (auth()->user()->role !== 'ADMIN') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ids = $request->ids;

        match ($module) {
            'users' => User::whereIn('id', $ids)->delete(),
            'customers' => Customer::whereIn('id', $ids)->delete(),
            'business-units' => BusinessUnit::whereIn('id', $ids)->delete(),
        };

        return response()->json(['message' => 'Bulk delete success']);
    }
}