<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../layout/message.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password_again = $_POST["password_again"];

    if (empty($username)) {
        zprava("../../", "Není zadáno uživatelské jméno", "register.php");
    }
    if (empty($password) || empty($password_again)) {
        zprava("../../", "Není zadáno heslo", "register.php");
    }
    if ($password !== $password_again) {
        zprava("../../", "Hesla se neshodují!", "register.php");
    }

    // Existuje už uživatel s tímto jménem?
    $statement = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $statement->execute([$username]);
    if ($statement->fetch()) {
        zprava("../../", "Jméno už existuje!", "register.php");
    }

    // Uložíme nového uživatele – heslo jen jako hash, nikdy jako text
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $statement = $pdo->prepare("INSERT INTO users (username, hash_password) VALUES (?, ?)");
    $statement->execute([$username, $hash]);

    header("Location: ../../login.php");
    exit;
}
