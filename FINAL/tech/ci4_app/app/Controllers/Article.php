<?php
namespace App\Controllers;

use App\Models\ArticleModel;

class Article extends BaseController
{
    public function show($id)
    {
        $model = new ArticleModel();
        $article = $model->where('status', 'published')->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Article not found');
        }

        return view('article', ['article' => $article]);
    }
}
