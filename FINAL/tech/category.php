
<?php
require_once 'db.php';
require_once 'auth.php';

$category = trim($_GET['category'] ?? '');
$cats = ['Artificial Intelligence', 'Programming', 'Cybersecurity', 'Technology'];

if ($category != '') {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE status='published' AND category=? ORDER BY created_at DESC");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM articles WHERE status='published' ORDER BY created_at DESC");
}

$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <p>Explore the latest news and articles from different technology categories.</p>
    <hr>

    <h2>Technology Categories</h2>

    <?php foreach ($cats as $cat): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h3><?php echo h($cat); ?></h3>
                <p>Read the latest news about <?php echo h($cat); ?> and new developments.</p>
                <a href="category.php?category=<?php echo urlencode($cat); ?>" class="btn btn-primary">View Articles</a>
            </div>
        </div>
    <?php endforeach; ?>

    <hr>
    <h2><?php echo $category ? h($category) : 'All Articles'; ?></h2>

    <?php foreach ($articles as $a): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h3><?php echo h($a['title']); ?></h3>
                <p><?php echo h(mb_strimwidth($a['content'], 0, 220, '...')); ?></p>
                <a href="article.php?id=<?php echo (int)$a['id']; ?>" class="btn btn-primary">Read More</a>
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
