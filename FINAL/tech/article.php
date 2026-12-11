
<?php
require_once 'db.php';
require_once 'auth.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ? AND status = 'published'");
$stmt->execute([$id]);
$a = $stmt->fetch();

if (!$a) {
    http_response_code(404);
    exit('Article not found.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Article - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container">

    <div class="row mt-3 mb-3">
        <div class="col-md-6">
            <h1>Latest Tech News</h1>
        </div>
        <div class="col-md-6">
            <form action="search.php" method="get">
                <input name="q" class="form-control" placeholder="Search news">
            </form>
        </div>
    </div>

    <hr>

    <h2><?= h($a['title']) ?></h2>
    <p>Learn about <?= h($a['title']) ?> and how it is changing the world of technology.</p>

    <hr>

    <?php if (!empty($a['image_path'])): ?>
        <img src="<?= h($a['image_path']) ?>" class="img-fluid mb-3" alt="Article image">
    <?php endif; ?>

    <div class="card mb-3">
        <div class="card-body">
            <h3>Introduction</h3>
            <p><?= nl2br(h($a['content'])) ?></p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h3>Article Content</h3>
            <p><?= nl2br(h($a['content'])) ?></p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Author:</strong> Shivani</p>
            <p><strong>Published Date:</strong> <?= date('d F Y', strtotime($a['created_at'])) ?></p>
            <p><strong>Category:</strong> <?= h($a['category']) ?></p>
        </div>
    </div>

    <a href="home.php">Back to Home</a>

    <hr>
    <p>Latest Tech News | 2026</p>

</div>
</body>
</html>
