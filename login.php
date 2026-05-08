<?php
session_start();

include "user.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['error'] = "Please enter username and password.";
    header("Location: index.php");
    exit();
}

if (isset($users[$username]) && $users[$username] === $password) {
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
    exit();
}

$_SESSION['error'] = "Invalid username or password!";
header("Location: index.php");
exit();