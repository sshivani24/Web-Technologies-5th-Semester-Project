<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">Latest Tech News</a>
        <a href="<?= site_url('/') ?>" class="btn btn-outline-light">Home</a>
    </div>
</nav>

<div class="container mt-5">

    <h2>Search Results</h2>

    <form action="<?= site_url('search') ?>" method="get" class="d-flex mb-4">
        <input
            type="text"
            name="q"
            class="form-control me-2"
            placeholder="Search articles..."
            value="<?= esc($query ?? '') ?>"
        >
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php if (!empty($query)): ?>
        <p>Results for: <strong><?= esc($query) ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($articles)): ?>

        <div class="row">

            <?php foreach ($articles as $article): ?>

                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">

                            <h5 class="card-title">
                                <?= esc($article['title']) ?>
                            </h5>

                            <p class="card-text">
                                <?= esc(mb_strimwidth(
                                    strip_tags($article['content']),
                                    0,
                                    180,
                                    '...'
                                )) ?>
                            </p>

                            <a
                                href="<?= site_url('article/' . $article['id']) ?>"
                                class="btn btn-primary"
                            >
                                Read More
                            </a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php elseif (!empty($query)): ?>

        <p>No articles found.</p>

    <?php else: ?>

        <p>Enter a keyword to search for articles.</p>

    <?php endif; ?>

</div>

</body>
</html>