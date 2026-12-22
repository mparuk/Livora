<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('penghuni.dashboard');
    }
}
