<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = [
            [
                'id' => 1,
                'title' => 'Introduction à Laravel',
                'author' => 'Jean Dupont',
                'content' => 'Découvrez les bases du framework Laravel...'
            ],
            [
                'id' => 2,
                'title' => 'Les composants Blade',
                'author' => 'Marie Martin',
                'content' => 'Apprenez à créer des composants réutilisables...'
            ],
            [
                'id' => 3,
                'title' => 'Le système de routing',
                'author' => 'Pierre Leroy',
                'content' => 'Maîtrisez le système de routing de Laravel...'
            ]
        ];

        return view('articles', compact('articles'));
    }
}