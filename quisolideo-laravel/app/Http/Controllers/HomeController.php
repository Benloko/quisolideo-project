<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $galleryFiles = glob(public_path('assets/gallery/*.{jpg,jpeg,png,gif,webp}'), GLOB_BRACE) ?: [];
        sort($galleryFiles, SORT_NATURAL | SORT_FLAG_CASE);

        $galleryUrls = array_map(
            fn ($path) => asset('assets/gallery/' . basename($path)),
            array_slice($galleryFiles, 0, 18)
        );

        // Actualités : le tableau est vide tant qu'aucune information n'est
        // publiée. Voir config/news.php pour ajouter une entrée plus tard.
        $news = config('news.items', []);

        return view('home', compact('galleryUrls', 'news'));
    }
}
