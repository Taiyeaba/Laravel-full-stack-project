<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard', [
            'totalRecipes'   => $user->recipes()->count(),
            'totalFavorites' => $user->favoriteRecipes()->count(),
            'totalReviews'   => $user->reviews()->count(),
            'latestRecipes'  => $user->recipes()->latest()->take(6)->get(),
        ]);
    }
}
