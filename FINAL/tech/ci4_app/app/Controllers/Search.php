<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Search extends BaseController
{
    public function index()
    {
        $query = $this->request->getGet('q');

        $model = new ArticleModel();

        $articles = [];

        if (!empty($query)) {
            $articles = $model
                ->where('status', 'published')
                ->groupStart()
                    ->like('title', $query)
                    ->orLike('headline', $query)
                    ->orLike('content', $query)
                ->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return view('search_results', [
            'articles' => $articles,
            'query' => $query
        ]);
    }
}