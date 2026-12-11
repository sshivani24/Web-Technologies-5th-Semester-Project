
<?php
require_once 'db.php';
require_once 'auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username == '' || $password == '' || $confirm == '') {
        $message = 'Please fill in all fields.';
    } elseif (strlen($username) < 3) {
        $message = 'Username must be at least 3 characters.';
    } elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters.';
    } elseif ($password != $confirm) {
        $message = 'Passwords do not match.';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hashedPassword]);

        header('Location: login.php?registered=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <h1 class="mt-3">Latest Tech News</h1>
    <hr>

    <h2>Create an Account</h2>
    <p>Sign up to continue.</p>
    <hr>

    <div class="card">
        <div class="card-body">

            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo h($message); ?></div>
            <?php endif; ?>

            <form action="signup.php" method="post">

                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" name="username" required minlength="3">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" required minlength="8">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" required minlength="8">
                </div>

                <button class="btn btn-primary" type="submit">Sign Up</button>
                <a class="btn btn-secondary" href="login.php">Back to Login</a>

            </form>
        </div>
    </div>

    <hr>
    <p>Latest Tech News | 2026</p>

</div>
</body>
</html>
