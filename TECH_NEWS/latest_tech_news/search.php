
<?php
require_once 'db.php';
require_once 'auth.php';

$q = trim($_GET['q'] ?? '');
$articles = [];

if ($q !== '') {
    $sql = "SELECT
                a.id,
                a.title,
                a.content,
                c.name AS category,
                a.created_at
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.status = 'published'
            AND (
                a.title LIKE ?
                OR a.content LIKE ?
                OR c.name LIKE ?
            )
            ORDER BY a.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $term = "%$q%";
    $stmt->execute([$term, $term, $term]);
    $articles = $stmt->fetchAll();
}

$cats = $pdo->query(
    "SELECT name FROM categories ORDER BY name ASC"
)->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Search Results - Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

    <h1 class="text-center mt-4 mb-5">Latest Tech News</h1>

    <div class="row">

        <div class="col-md-3 border-end">

            <form action="search.php" method="get">

                <input
                    name="q"
                    value="<?= h($q) ?>"
                    class="form-control mb-3"
                    placeholder="Search"
                >

                <button class="btn btn-primary">Search</button>

            </form>

            <h4 class="mt-4">Categories</h4>

            <div class="list-group mb-4">

                <?php foreach ($cats as $c): ?>

                    <a
                        href="category.php?category=<?= urlencode($c) ?>"
                        class="list-group-item list-group-item-action"
                    >
                        <?= h($c) ?>
                    </a>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="col-md-9">

            <h2>Search Results</h2>

            <p>Latest technology news and articles</p>

            <hr>

            <?php if ($q === ''): ?>

                <p>Enter a keyword to search.</p>

            <?php elseif (!$articles): ?>

                <p>No matching articles found.</p>

            <?php else: ?>

                <?php foreach ($articles as $a): ?>

                    <div class="card mb-3">

                        <div class="card-body">

                            <h3><?= h($a['title']) ?></h3>

                            <p>
                                <?= h(mb_strimwidth($a['content'], 0, 220, '...')) ?>
                            </p>

                            <a
                                href="article.php?id=<?= (int)$a['id'] ?>"
                                class="btn btn-primary"
                            >
                                Read More
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

    <hr>

    <p>Latest Tech News | 2026</p>

</div>

</body>
</html>
