
<?php
require_once 'db.php';
require_once 'auth.php';
require_login();

$id = $_GET['id'] ?? 0;
$editing = $id > 0;
$message = '';

$article = [
    'title' => '',
    'category' => '',
    'content' => '',
    'status' => 'published',
    'image_path' => ''
];

// Get article details when editing
if ($editing) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
    $stmt->execute([$id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
        exit('Article not found.');
    }
}

// Save article
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? 'published';
    $image = $article['image_path'];

    if ($title == '' || $category == '' || $content == '') {
        $message = 'Please fill in all fields.';
    } elseif (!in_array($status, ['published', 'draft'])) {
        $message = 'Invalid status.';
    } else {

        // Upload image
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $info = getimagesize($_FILES['image']['tmp_name']);

            if ($_FILES['image']['error'] != 0 ||
                $_FILES['image']['size'] > 3145728 ||
                !$info || !in_array($info['mime'], $allowed)) {
                $message = 'Please upload a valid image under 3 MB.';
            } else {
                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }

                $file = 'news_' . uniqid() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

                if (move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$file)) {
                    $image = 'uploads/'.$file;
                } else {
                    $message = 'Image upload failed.';
                }
            }
        }

        // Insert or update
        if ($message == '') {
            if ($editing) {
                $sql = "UPDATE articles SET title=?, category=?, content=?, status=?, image_path=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $category, $content, $status, $image, $id]);
            } else {
                $sql = "INSERT INTO articles (title, category, content, status, image_path) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $category, $content, $status, $image]);
            }

            header('Location: adminarticlepage.php');
            exit;
        }
    }

    $article['title'] = $title;
    $article['category'] = $category;
    $article['content'] = $content;
    $article['status'] = $status;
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

    <h2><?php echo $editing ? 'Edit Article' : 'Add New Article'; ?></h2>
    <p>Enter the article details below.</p>
    <hr>

    <?php if ($message != ''): ?>
        <div class="alert alert-danger"><?php echo h($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label" for="title">Article Title</label>
                    <input id="title" name="title" class="form-control"
                        value="<?php echo h($article['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="category">Category</label>
                    <select id="category" name="category" class="form-select" required>
                        <option value="">Select Category</option>

                        <?php foreach (['Artificial Intelligence','Programming','Cybersecurity','Technology'] as $c): ?>
                            <option value="<?php echo h($c); ?>"
                                <?php if ($article['category'] == $c) echo 'selected'; ?>>
                                <?php echo h($c); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="content">Article Content</label>
                    <textarea id="content" name="content" rows="5"
                        class="form-control" required><?php echo h($article['content']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="published" <?php if ($article['status']=='published') echo 'selected'; ?>>Published</option>
                        <option value="draft" <?php if ($article['status']=='draft') echo 'selected'; ?>>Draft</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="image">Upload Image</label>
                    <input id="image" type="file" name="image" class="form-control"
                        accept="image/jpeg,image/png,image/gif,image/webp">
                </div>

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
