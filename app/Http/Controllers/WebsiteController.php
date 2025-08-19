<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actualite;
use App\Models\Realisation;

class WebsiteController extends Controller
{

public function index()
{
    $latestActualites = Actualite::latest()->take(3)->get();

    // On récupère les 3 dernières réalisations
    $latestRealisations = Realisation::latest()->take(3)->get();

    return view('website.index', compact('latestActualites', 'latestRealisations'));
}



    public function about()
    {
        return view('website.about');
    }

    public function acp()
    {
        return view('website.acp');
    }

    public function realisation()
{
    // Récupérer toutes les réalisations les plus récentes, 6 par page
    $realisations = Realisation::latest()->paginate(6);

    return view('website.realisations.index', compact('realisations'));
}

public function showRealisation($id)
{
    $realisation = Realisation::findOrFail($id);
    $relatedRealisations = Realisation::where('id', '!=', $id)
        ->latest()
        ->take(3)
        ->get();

    return view('website.realisations.show', compact('realisation', 'relatedRealisations'));
}

    public function actualites()
    {
        // Récupérer les actualités les plus récentes avec pagination
        $actualites = Actualite::latest()->paginate(6);

        return view('website.actualites.index', compact('actualites'));
    }
    public function showActualite($id)
{
    $actualite = Actualite::findOrFail($id);
    return view('website.actualites.show', compact('actualite'));
}

}
