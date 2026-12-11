
<?php
require "db.php";

$sql = "SELECT * FROM articles";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latest Tech News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

    <h1 class="mt-3">Latest Tech News</h1>

    <hr>

    <h2>Latest Articles</h2>

    <?php foreach ($articles as $article): ?>

        <div class="card mb-3">
            <div class="card-body">

                <h3>
                    <?php echo htmlspecialchars($article['title']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($article['content']); ?>
                </p>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($article['category'] ?? 'General'); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($article['status']); ?>
                </p>

            </div>
        </div>

    <?php endforeach; ?>

</div>

</body>
</html>
