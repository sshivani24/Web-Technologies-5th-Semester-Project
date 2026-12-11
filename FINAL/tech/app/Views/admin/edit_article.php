
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article - Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            Latest Tech News
        </a>

        <a href="<?= site_url('my-articles') ?>" class="btn btn-outline-light">
            My Articles
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="card shadow">
        <div class="card-body p-4">

            <h2 class="mb-4">Edit Article</h2>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <p class="mb-1"><?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('admin/articles/update/' . $article['id']) ?>"
                  method="post"
                  enctype="multipart/form-data">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Article Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= esc(old('title', $article['title'])) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Headline</label>
                    <input type="text" name="headline" class="form-control"
                           value="<?= esc(old('headline', $article['headline'])) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= esc($category['id']) ?>"
                                <?= old('category_id', $article['category_id']) == $category['id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Article Content</label>
                    <textarea name="content" class="form-control"
                              rows="8" required><?= esc(old('content', $article['content'])) ?></textarea>
                </div>

                <?php if (!empty($article['image'])): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="<?= base_url('uploads/' . $article['image']) ?>"
                             alt="Current article image"
                             style="max-width: 200px; height: auto;">
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <label class="form-label">Replace Image (Optional)</label>
                    <input type="file" name="image" class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                </div>

                <button type="submit" name="action" value="draft"
                        class="btn btn-secondary">
                    Save as Draft
                </button>

                <button type="submit" name="action" value="publish"
                        class="btn btn-primary">
                    Update & Publish
                </button>

                <a href="<?= site_url('my-articles') ?>"
                   class="btn btn-outline-dark">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
