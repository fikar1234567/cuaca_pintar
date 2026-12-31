<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;


class AdminController extends Controller
{
    /**
     * Menampilkan dashboard administrator.
     */
    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'admin' => $request->user(),
        ]);
    }
}
