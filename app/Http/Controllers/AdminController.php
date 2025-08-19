<?php

namespace App\Http\Controllers;
use App\Models\Actualite;
use App\Models\Realisation;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function index()
    {
        $actualitesCount = Actualite::count();
        $realisationsCount = Realisation::count();
        $messagesNonLus = 42; // exemple statique
        $evenementsAVenir = 8; // exemple statique

        $latestActualites = Actualite::latest()->take(5)->get();
        $latestRealisations = Realisation::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'actualitesCount',
            'realisationsCount',
            'messagesNonLus',
            'evenementsAVenir',
            'latestActualites',
            'latestRealisations'
        ));
    }
}
