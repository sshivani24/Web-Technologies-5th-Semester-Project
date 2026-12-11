
<?php
require_once 'db.php';
require_once 'auth.php';

$category = trim($_GET['category'] ?? '');

// Fetch categories from the database
$catStmt = $pdo->query("SELECT name FROM categories ORDER BY name ASC");
$cats = $catStmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch articles with their category names
$sql = "SELECT 
            a.id,
            a.title,
            a.content,
            c.name AS category,
            a.created_at
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE a.status = 'published'";

if ($category !== '') {
    $sql .= " AND c.name = ?";
}

$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);

if ($category !== '') {
    $stmt->execute([$category]);
} else {
    $stmt->execute();
}

$articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Categories - Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

    <h1 class="mt-3">Latest Tech News</h1>

    <nav class="mb-3">
        <a href="home.php">Home</a> |
        <a href="category.php">Categories</a> |
        <a href="login.php">Login</a>
    </nav>

    <hr>

    <h2>Welcome to Latest Tech News</h2>

    <p>
        Explore the latest news and articles from different technology categories.
    </p>

    <hr>

    <h2>Technology Categories</h2>

    <?php foreach ($cats as $cat): ?>

        <div class="card mb-3">
            <div class="card-body">

                <h3><?= h($cat) ?></h3>

                <p>
                    Read the latest news about <?= h($cat) ?> and new developments.
                </p>

                <a href="category.php?category=<?= urlencode($cat) ?>"
                   class="btn btn-primary">
                    View Articles
                </a>

            </div>
        </div>

    <?php endforeach; ?>

    <hr>

    <h2>
        <?= $category !== '' ? h($category) : 'All Articles' ?>
    </h2>

    <?php foreach ($articles as $a): ?>

        <div class="card mb-3">
            <div class="card-body">

                <h3><?= h($a['title']) ?></h3>

                <p>
                    <?= h(mb_strimwidth($a['content'], 0, 220, '...')) ?>
                </p>

                <a href="article.php?id=<?= (int)$a['id'] ?>"
                   class="btn btn-primary">
                    Read More
                </a>

            </div>
        </div>

    <?php endforeach; ?>

    <?php if (!$articles): ?>
        <p>No articles found in this category.</p>
    <?php endif; ?>

    <hr>

    <p>Latest Tech News | 2026</p>

</div>

</body>
</html>
