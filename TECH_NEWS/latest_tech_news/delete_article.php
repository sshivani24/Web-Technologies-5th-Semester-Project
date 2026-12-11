
<?php
require_once 'db.php';
require_once 'auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: adminarticlepage.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid article ID.');
}

// Actual database column is "image", not "image_path"
$stmt = $pdo->prepare('SELECT image FROM articles WHERE id = ?');
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if ($article) {
    $delete = $pdo->prepare('DELETE FROM articles WHERE id = ?');
    $delete->execute([$id]);

    if (!empty($article['image'])) {
        $path = __DIR__ . '/uploads/' . basename($article['image']);
        $uploadsDir = realpath(__DIR__ . '/uploads');
        $realPath = realpath($path);

        if (
            $uploadsDir !== false &&
            $realPath !== false &&
            strpos($realPath, $uploadsDir . DIRECTORY_SEPARATOR) === 0 &&
            is_file($realPath)
        ) {
            unlink($realPath);
        }
    }
}

header('Location: adminarticlepage.php');
exit;
?>
