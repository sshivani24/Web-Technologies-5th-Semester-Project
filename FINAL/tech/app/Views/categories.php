
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">

    <h1>Latest Tech News</h1>

    <nav class="mb-4">
        <a href="<?= site_url('/') ?>">Home</a> |
        <a href="<?= site_url('categories') ?>">Categories</a> |
        <a href="<?= site_url('login') ?>">Login</a>
    </nav>

    <hr>

    <h2>Categories</h2>

    <?php foreach ($categories as $category): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h3><?= esc($category['name']) ?></h3>
                <p><?= esc($category['description']) ?></p>
                <a href="<?= site_url('category/' . $category['id']) ?>"
                   class="btn btn-primary">View Articles</a>
            </div>
        </div>
    <?php endforeach; ?>

    <a href="<?= site_url('/') ?>">Back to Home</a>

    <hr>
    <p>Latest Tech News | 2026</p>
</div>
</body>
</html>
