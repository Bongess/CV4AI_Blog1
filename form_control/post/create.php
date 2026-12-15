<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../layout/message.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $minTitleLength = 5;

    if (empty($title)) {
        zprava("../../", "Musíš vyplnit nadpis", "create_post.php");
    }
    if (empty($content)) {
        zprava("../../", "Musíš vyplnit obsah", "create_post.php");
    }
    // mb_strlen počítá znaky správně i s háčky a čárkami
    if (mb_strlen($title) < $minTitleLength) {
        zprava("../../", "Minimální délka nadpisu je: " . $minTitleLength, "create_post.php");
    }

    $statement = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $statement->execute([$title, $content]);

    // Po uložení pošleme uživatele zpět na hlavní stránku
    header("Location: ../../index.php");
    exit;
}
