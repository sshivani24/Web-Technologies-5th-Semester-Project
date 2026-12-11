
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($article['title']) ?> - Latest Tech News</title>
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

    <h2><?= esc($article['title']) ?></h2>

    <p>By Shivani</p>
    <p><?= esc(date('d F Y', strtotime($article['created_at']))) ?></p>

    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . esc($article['image'])) ?>"
             class="img-fluid mb-3" alt="Article image">
    <?php endif; ?>

    <div class="mb-4">
        <?= nl2br(esc($article['content'])) ?>
    </div>

    <a href="<?= site_url('/') ?>" class="btn btn-primary">Back to Home</a>

    <hr>
    <p>Latest Tech News | 2026</p>
</div>
</body>
</html>
