<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class MyArticles extends BaseController
{
    public function index()
    {
        // Check whether the user is logged in
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new ArticleModel();

        // Fetch only articles created by the logged-in user
        $articles = $model
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('my_articles', [
            'articles' => $articles
        ]);
    }
}