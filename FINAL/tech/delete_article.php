<?php
require_once 'db.php';
require_once 'auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: adminarticlepage.php'); exit; }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid article ID.'); }
$stmt = $pdo->prepare('SELECT image_path FROM articles WHERE id=?');
$stmt->execute([$id]); $article = $stmt->fetch();
if ($article) {
    $delete = $pdo->prepare('DELETE FROM articles WHERE id=?');
    $delete->execute([$id]);
    if (!empty($article['image_path'])) {
        $path = __DIR__ . '/' . $article['image_path'];
        if (is_file($path) && strpos(realpath($path), realpath(__DIR__ . '/uploads')) === 0) { unlink($path); }
    }
}
header('Location: adminarticlepage.php');
exit;
?>
