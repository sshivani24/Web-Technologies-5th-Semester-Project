
<?php
require_once 'db.php';
require_once 'auth.php';

// Get all published articles
$sql = "SELECT id, title, content, created_at
        FROM articles
        WHERE status = 'published'
        ORDER BY created_at DESC";

$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latest Tech News</title>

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

    <nav class="mb-4">
        <a href="home.php">Home</a> |
        <a href="category.php">Categories</a> |
        <a href="login.php">Login</a>
    </nav>

    <hr>

    <h1>Welcome to Latest Tech News</h1>

    <p>
        Welcome to Latest Tech News, a simple technology news website.
        Here you can read articles about technology, programming,
        artificial intelligence and cybersecurity.
    </p>

    <hr>

    <h2>Latest Articles</h2>

    <?php foreach ($articles as $a): ?>

        <div class="card mb-3">

            <div class="card-body">

                <h3>
                    <?php echo h($a['title']); ?>
                </h3>

                <p>
                    <?php echo h(mb_strimwidth($a['content'], 0, 220, '...')); ?>
                </p>

                <p>By Shivani</p>

                <p>
                    <?php echo h(date('d F Y', strtotime($a['created_at']))); ?>
                </p>

                <a href="article.php?id=<?php echo (int)$a['id']; ?>"
                   class="btn btn-primary">
                    Read More
                </a>

            </div>

        </div>

    <?php endforeach; ?>

    <?php if (!$articles): ?>

        <p>No published articles yet.</p>

    <?php endif; ?>

    <hr>

    <p>Latest Tech News | 2026</p>

</div>

</body>
</html>
<?php
echo "PHP is working!";
?>