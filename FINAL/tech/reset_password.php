
<?php
require_once 'db.php';

$username = 'shivani';
$newPassword = 'temporary';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);

$stmt->execute([$hashedPassword, $username]);

if ($stmt->rowCount() > 0) {
    echo "Password updated successfully!";
} else {
    echo "No password change was made. The user may not exist, or the password was already identical.";
}
?>
