<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Admin extends BaseController
{
    private function checkLogin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return null;
    }

    // CREATE ARTICLE FORM
    public function create()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $categoryModel = new CategoryModel();

        return view('admin/create_article', [
            'categories' => $categoryModel->findAll()
        ]);
    }

    // STORE NEW ARTICLE
    public function store()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'headline' => 'permit_empty|max_length[255]',
            'category_id' => 'required|integer',
            'content' => 'required|min_length[10]',
            'image' => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = null;

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $imageName);
        }

        $status = $this->request->getPost('action') === 'publish'
            ? 'published'
            : 'draft';

        $model = new ArticleModel();

        $model->insert([
            'user_id' => session()->get('user_id'),
            'category_id' => $this->request->getPost('category_id'),
            'title' => $this->request->getPost('title'),
            'headline' => $this->request->getPost('headline'),
            'content' => $this->request->getPost('content'),
            'image' => $imageName,
            'status' => $status,
            'published_at' => $status === 'published'
                ? date('Y-m-d H:i:s')
                : null
        ]);

        return redirect()->to('/my-articles')
            ->with('success', 'Article saved successfully.');
    }

    // EDIT ARTICLE FORM
    public function edit($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $articleModel = new ArticleModel();

        $article = $articleModel
            ->where('user_id', session()->get('user_id'))
            ->find($id);

        if (!$article) {
            return redirect()->to('/my-articles')
                ->with('error', 'Article not found.');
        }

        $categoryModel = new CategoryModel();

        return view('admin/edit_article', [
            'article' => $article,
            'categories' => $categoryModel->findAll()
        ]);
    }

    // UPDATE ARTICLE
    public function update($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $articleModel = new ArticleModel();

        $article = $articleModel
            ->where('user_id', session()->get('user_id'))
            ->find($id);

        if (!$article) {
            return redirect()->to('/my-articles')
                ->with('error', 'Article not found.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'headline' => 'permit_empty|max_length[255]',
            'category_id' => 'required|integer',
            'content' => 'required|min_length[10]',
            'image' => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Preserve existing image
        $imageName = $article['image'];

        $image = $this->request->getFile('image');

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $imageName);
        }

        $status = $this->request->getPost('action') === 'publish'
            ? 'published'
            : 'draft';

        $articleModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'title' => $this->request->getPost('title'),
            'headline' => $this->request->getPost('headline'),
            'content' => $this->request->getPost('content'),
            'image' => $imageName,
            'status' => $status,
            'published_at' => $status === 'published'
                ? ($article['published_at'] ?: date('Y-m-d H:i:s'))
                : null
        ]);

        return redirect()->to('/my-articles')
            ->with('success', 'Article updated successfully.');
    }

    // DELETE ARTICLE
    public function delete($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $articleModel = new ArticleModel();

        // Only allow the owner to delete their article
        $article = $articleModel
            ->where('user_id', session()->get('user_id'))
            ->find($id);

        if (!$article) {
            return redirect()->to('/my-articles')
                ->with('error', 'Article not found.');
        }

        // Delete uploaded image if it exists
        if (!empty($article['image'])) {
            $imagePath = FCPATH . 'uploads/' . $article['image'];

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        $articleModel->delete($id);

        return redirect()->to('/my-articles')
            ->with('success', 'Article deleted successfully.');
    }
}
