
<?php
require_once 'db.php';
require_once 'auth.php';

// Redirect if already logged in
if (!empty($_SESSION['user_id'])) {
    header('Location: adminarticlepage.php');
    exit;
}

$message = '';

if (isset($_GET['registered'])) {
    $message = 'Account created successfully. Please log in.';
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username == '' || $password == '') {
        $message = 'Please enter your username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: adminarticlepage.php');
            exit;
        } else {
            $message = 'Invalid username or password. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Latest Tech News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <h1 class="mt-3">Latest Tech News</h1>
    <hr>

    <h2>Welcome to Latest Tech News</h2>
    <p>Login to your account to continue.</p>
    <hr>

    <h2>Login</h2>

    <div class="card">
        <div class="card-body">

            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo h($message); ?></div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input id="username" name="username" class="form-control"
                        placeholder="Enter your username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password"
                        class="form-control" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <p class="mt-3">Do not have an account? <a href="signup.php">Sign Up</a></p>

        </div>
    </div>

    <hr>
    <p>Latest Tech News | 2026</p>

</div>
</body>
</html>
