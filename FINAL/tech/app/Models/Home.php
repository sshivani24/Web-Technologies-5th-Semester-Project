<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Home extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();

        $data['articles'] = $articleModel->getPublishedArticles();

        return view('home', $data);
    }
}
