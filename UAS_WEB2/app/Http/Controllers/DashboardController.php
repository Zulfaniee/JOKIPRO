<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'joki'     => redirect()->route('joki.dashboard'),
            default    => redirect()->route('customer.orders.index'),
        };
    }
}
