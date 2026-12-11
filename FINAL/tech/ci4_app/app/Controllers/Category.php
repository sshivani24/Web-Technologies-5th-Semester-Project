<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ArticleModel;

class Category extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();

        return view('categories', [
            'categories' => $model->findAll()
        ]);
    }

    public function show($id)
    {
        $categoryModel = new CategoryModel();
        $articleModel = new ArticleModel();

        $category = $categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $articles = $articleModel
            ->where('category_id', $id)
            ->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('category_articles', [
            'category' => $category,
            'articles' => $articles
        ]);
    }
}
