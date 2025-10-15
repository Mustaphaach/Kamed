<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Switch application language
     * 
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch($locale)
    {
        // Validate the locale
        $availableLocales = ['fr', 'en', 'ar'];
        
        if (!in_array($locale, $availableLocales)) {
            $locale = 'fr'; // Default to French
        }
        
        // Store the locale in session
        Session::put('locale', $locale);
        
        // Set the application locale
        App::setLocale($locale);
        
        // Redirect back to the previous page
        return redirect()->back();
    }
}
