<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models;

class DashboardController extends Controller
{

    /**
     * Display the user's profile form.
     */
    public function index(): View
    {
        $user = Auth::user();


        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
}
