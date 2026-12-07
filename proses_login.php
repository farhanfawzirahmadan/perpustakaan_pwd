<?php
session_start();
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($username === "" || $password === "") {
    header("Location: login.php?error=empty");
    exit;
}

$query = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true);

    $_SESSION["login"] = true;
    $_SESSION["username"] = $user["username"];
    $_SESSION["user_id"] = $user["id"];

    header("Location: data.php");
    exit;
}

$_SESSION['login_error'] = "Username atau password salah.";
header("Location: login.php?error=invalid");
exit;