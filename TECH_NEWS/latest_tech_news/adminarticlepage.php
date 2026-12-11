<?php
require_once 'db.php'; require_once 'auth.php'; require_login();
$published=$pdo->query("SELECT id,title,created_at FROM articles WHERE status='published' ORDER BY created_at DESC")->fetchAll();
$drafts=$pdo->query("SELECT id,title,created_at FROM articles WHERE status='draft' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Latest Tech News</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container">
<h1 class="mt-3">Latest Tech News</h1><form action="search.php" method="get" class="mb-3"><input name="q" class="form-control" placeholder="Search articles"></form><hr>
<h2><?= h($_SESSION['username']) ?></h2><p>Manage your published articles and drafts.</p>
<a href="addedit.php" class="btn btn-primary mb-4">Add New Article</a><a href="logout.php" class="btn btn-secondary mb-4 ms-2">Logout</a>
<h2>Published Articles</h2><?php foreach($published as $a): ?><div class="card mb-3"><div class="card-body"><h3><?= h($a['title']) ?></h3><p>Published Date: <?= h(date('d F Y',strtotime($a['created_at']))) ?></p><a href="addedit.php?id=<?= (int)$a['id'] ?>" class="btn btn-primary">Edit</a><form action="delete_article.php" method="post" class="d-inline" onsubmit="return confirm('Delete this article?')"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="btn btn-danger">Delete</button></form></div></div><?php endforeach; ?>
<?php if(!$published): ?><p>No published articles.</p><?php endif; ?><hr><h2>Drafts</h2><?php foreach($drafts as $a): ?><div class="card mb-3"><div class="card-body"><h3><?= h($a['title']) ?></h3><p>Status: Draft</p><a href="addedit.php?id=<?= (int)$a['id'] ?>" class="btn btn-primary">Edit</a><form action="delete_article.php" method="post" class="d-inline" onsubmit="return confirm('Delete this article?')"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="btn btn-danger">Delete</button></form></div></div><?php endforeach; ?>
<?php if(!$drafts): ?><p>No drafts.</p><?php endif; ?>
<hr><p>Latest Tech News | 2026</p></div></body></html>