<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die('Please provide email and password.');
}

ensure_users_table($mysqli);

$stmt = $mysqli->prepare('SELECT id, username, password_hash FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $stmt->close();
    die('Invalid credentials.');
}
$stmt->bind_result($id, $username, $hash);
$stmt->fetch();
$stmt->close();

if ($hash === null || !password_verify($password, $hash)) {
    die('Invalid credentials.');
}

// Login success
$_SESSION['user_id'] = $id;
$_SESSION['username'] = $username;
header('Location: index.html');
exit;

?>
