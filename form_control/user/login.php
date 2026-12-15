<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../layout/message.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["username"])) {
        zprava("../../", "Vyplň uživatelské jméno!", "login.php");
    } else if (empty($_POST["password"])) {
        zprava("../../", "Vyplň heslo!", "login.php");
    }

    $statement = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $statement->execute([$_POST["username"]]);
    $user = $statement->fetch();

    if ($user && password_verify($_POST["password"], $user["hash_password"])) {
        session_start();
        // Po přihlášení nové ID session – ochrana proti podstrčené session
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];
        header("Location: ../../dashboard.php");
        exit;
    } else {
        zprava("../../", "Špatné uživatelské jméno nebo heslo.", "login.php");
    }
}
