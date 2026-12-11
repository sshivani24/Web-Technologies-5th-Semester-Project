
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($category['name']) ?> - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">

    <h1>Latest Tech News</h1>

    <nav class="mb-4">
        <a href="<?= site_url('/') ?>">Home</a> |
        <a href="<?= site_url('categories') ?>">Categories</a>
    </nav>

    <hr>

    <h2><?= esc($category['name']) ?></h2>
    <p><?= esc($category['description']) ?></p>

    <h3>Articles</h3>

    <?php foreach ($articles as $a): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h4><?= esc($a['title']) ?></h4>
                <p><?= esc(mb_strimwidth(strip_tags($a['content']), 0, 220, '...')) ?></p>
                <p>By Shivani</p>
                <a href="<?= site_url('article/' . $a['id']) ?>"
                   class="btn btn-primary">Read More</a>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($articles)): ?>
        <p>No published articles in this category yet.</p>
    <?php endif; ?>

    <a href="<?= site_url('categories') ?>">Back to Categories</a>

    <hr>
    <p>Latest Tech News | 2026</p>

</div>
</body>
</html>
