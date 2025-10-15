<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Liste des pages autorisées
    protected $allowedPages = [
        'welcome',
        'actualites', 
        'contact',
        'kamed-distribution',
        'kamed-transport',
        'les activite',
        'Nos filiales',
        'services',
        'dashboard'
    ];

    public function show($page = 'welcome')
    {
        // Vérifier si la page est autorisée
        if (!in_array($page, $this->allowedPages)) {
            abort(404);
        }

        // Vérifier si le fichier de vue existe
        if (!view()->exists($page)) {
            abort(404);
        }

        return view($page);
    }
}
use App\Http\Controllers\PageController;

// Page d'accueil
Route::get('/', [PageController::class, 'show'])->name('home');

// Route dynamique pour toutes les pages
Route::get('/{page}', [PageController::class, 'show'])->name('page.show')
     ->where('page', 'actualites|contact|kamed-distribution|kamed-transport|les-activites|nos-filiales|services');
