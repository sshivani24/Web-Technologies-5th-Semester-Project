
<?php
require_once 'db.php';
require_once 'auth.php';

require_login();

// Fetch categories from the database
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$editing = $id && $id > 0;

$article = [
    'title' => '',
    'category_id' => '',
    'content' => '',
    'status' => 'published',
    'image' => null
];

$message = '';

// Load existing article
if ($editing) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if (!$row) {
        http_response_code(404);
        exit('Article not found.');
    }

    $article = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'published';

    if ($title === '' || !$category_id || $content === '') {
        $message = 'Please fill in all fields.';
    } elseif (!in_array($status, ['published', 'draft'], true)) {
        $message = 'Invalid status.';
    } else {

        // Verify category exists
        $check = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $check->execute([$category_id]);

        if (!$check->fetch()) {
            $message = 'Please select a valid category.';
        }

        // Keep existing image if no new image is uploaded
        $image = $article['image'] ?? null;

        // Handle image upload
        if (
            $message === '' &&
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            if (
                $_FILES['image']['error'] !== UPLOAD_ERR_OK ||
                $_FILES['image']['size'] > 3 * 1024 * 1024
            ) {
                $message = 'Image must be under 3 MB.';
            } else {
                $info = getimagesize($_FILES['image']['tmp_name']);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/gif' => 'gif',
                    'image/webp' => 'webp'
                ];

                if (!$info || !isset($allowed[$info['mime']])) {
                    $message = 'Please upload a JPG, PNG, GIF or WEBP image.';
                } else {
                    $folder = __DIR__ . '/uploads';

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    $file = 'news_' . bin2hex(random_bytes(8)) . '.' . $allowed[$info['mime']];

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $folder . '/' . $file)) {
                        $image = 'uploads/' . $file;
                    } else {
                        $message = 'Image upload failed.';
                    }
                }
            }
        }

        // Save article
        if ($message === '') {
            try {
                if ($editing) {
                    $stmt = $pdo->prepare("
                        UPDATE articles
                        SET title = ?,
                            headline = ?,
                            category_id = ?,
                            content = ?,
                            status = ?,
                            image = ?,
                            published_at = CASE WHEN ? = 'published' THEN COALESCE(published_at, NOW()) ELSE NULL END,
                            updated_at = NOW()
                        WHERE id = ?
                    ");

                    $stmt->execute([
                        $title,
                        $title,
                        $category_id,
                        $content,
                        $status,
                        $image,
                        $status,
                        $id
                    ]);

                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO articles
                        (user_id, category_id, title, headline, content, image, status, published_at, created_at, updated_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, 
                            CASE WHEN ? = 'published' THEN NOW() ELSE NULL END,
                            NOW(), NOW())
                    ");

                    $stmt->execute([
                        $_SESSION['user_id'],
                        $category_id,
                        $title,
                        $title,
                        $content,
                        $image,
                        $status,
                        $status
                    ]);
                }

                header('Location: adminarticlepage.php');
                exit;

            } catch (PDOException $e) {
                $message = 'Unable to save article. Database error: ' . $e->getMessage();
            }
        }
    }

    $article = array_merge($article, [
        'title' => $title,
        'category_id' => $category_id ?: '',
        'content' => $content,
        'status' => $status,
        'image' => $image
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add/Edit Article - Latest Tech News</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container">

<h1 class="mt-3">Latest Tech News</h1>
<hr>

<h2><?= $editing ? 'Edit Article' : 'Add New Article' ?></h2>
<p>Enter the article details below.</p>
<hr>

<?php if ($message): ?>
<div class="alert alert-danger"><?= h($message) ?></div>
<?php endif; ?>

<div class="card">
<div class="card-body">

<form method="post" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label" for="title">Article Title</label>
<input
    id="title"
    name="title"
    class="form-control"
    value="<?= h($article['title']) ?>"
    required>
</div>

<div class="mb-3">
<label class="form-label" for="category_id">Category</label>

<select id="category_id" name="category_id" class="form-select" required>
<option value="">Select Category</option>

<?php foreach ($categories as $c): ?>
<option
    value="<?= (int)$c['id'] ?>"
    <?= (string)$article['category_id'] === (string)$c['id'] ? 'selected' : '' ?>>
    <?= h($c['name']) ?>
</option>
<?php endforeach; ?>

</select>
</div>

<div class="mb-3">
<label class="form-label" for="content">Article Content</label>
<textarea
    id="content"
    name="content"
    rows="5"
    class="form-control"
    required><?= h($article['content']) ?></textarea>
</div>

<div class="mb-3">
<label class="form-label" for="status">Status</label>

<select id="status" name="status" class="form-select">
<option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>Published</option>
<option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
</select>
</div>

<div class="mb-3">
<label class="form-label" for="image">Upload Image</label>
<input
    id="image"
    type="file"
    name="image"
    class="form-control"
    accept="image/jpeg,image/png,image/gif,image/webp">
</div>

<?php if (!empty($article['image'])): ?>
<p>Current image: <?= h($article['image']) ?></p>
<?php endif; ?>

<button class="btn btn-primary" type="submit">Save Article</button>
<a href="adminarticlepage.php" class="btn btn-secondary">Cancel</a>

</form>
</div>
</div>

<hr>
<p>Latest Tech News | 2026</p>

</div>
</body>
</html>
