<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessUnit;
use App\Models\Customer;
use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_customers' => Customer::count(),
            'total_business_units' => BusinessUnit::count()
        ]);
    }
}