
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
