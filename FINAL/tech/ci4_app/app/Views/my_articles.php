
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Articles - Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            color: #000000;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e5e5;
        }

        .navbar-brand {
            color: #000000;
            font-weight: 600;
        }

        .navbar-brand:hover {
            color: #000000;
        }

        .card {
            background-color: #ffffff;
            color: #000000;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
        }

        .card-title {
            color: #000000;
            font-weight: 600;
        }

        .btn-blue {
            background-color: #0d6efd;
            color: #ffffff;
            border: 1px solid #0d6efd;
        }

        .btn-blue:hover {
            background-color: #0b5ed7;
            color: #ffffff;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #ffffff;
            border: 1px solid #dc3545;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
            color: #ffffff;
        }

        .btn-outline {
            background-color: #ffffff;
            color: #000000;
            border: 1px solid #cccccc;
        }

        .btn-outline:hover {
            background-color: #f5f5f5;
            color: #000000;
        }

        .status {
            color: #000000;
            background-color: #ffffff;
            border: 1px solid #dddddd;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .alert {
            background-color: #ffffff;
            color: #000000;
            border: 1px solid #dddddd;
        }

        h2 {
            color: #000000;
            font-weight: 600;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            Latest Tech News
        </a>

        <div>
            <a href="<?= site_url('/') ?>" class="btn btn-outline btn-sm">
                Home
            </a>

            <a href="<?= site_url('logout') ?>" class="btn btn-outline btn-sm">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>My Articles</h2>

        <a href="<?= site_url('admin/articles/create') ?>"
           class="btn btn-blue">
            + Add New Article
        </a>

    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($articles)): ?>

        <div class="row">

            <?php foreach ($articles as $article): ?>

                <div class="col-md-6 mb-4">

                    <div class="card h-100">

                        <div class="card-body">

                            <h5 class="card-title mb-3">
                                <?= esc($article['title']) ?>
                            </h5>

                            <p>
                                <?= esc(mb_strimwidth(
                                    strip_tags($article['content']),
                                    0,
                                    180,
                                    '...'
                                )) ?>
                            </p>

                            <p>
                                <strong>Status:</strong>

                                <span class="status">
                                    <?= esc(ucfirst($article['status'])) ?>
                                </span>
                            </p>

                            <div class="d-flex gap-2 flex-wrap">

                                <!-- Edit Button -->
                                <a href="<?= site_url('admin/articles/edit/' . $article['id']) ?>"
                                   class="btn btn-blue btn-sm">
                                    Edit
                                </a>

                                <!-- View Article Button -->
                                <?php if ($article['status'] === 'published'): ?>

                                    <a href="<?= site_url('article/' . $article['id']) ?>"
                                       class="btn btn-outline btn-sm">
                                        View Article
                                    </a>

                                <?php endif; ?>

                                <!-- Delete Button -->
                                <form action="<?= site_url('admin/articles/delete/' . $article['id']) ?>"
                                      method="post"
                                      onsubmit="return confirm('Are you sure you want to permanently delete this article?');">

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="btn btn-delete btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert text-center">
            You haven't created any articles yet.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
