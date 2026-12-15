<?php
require_once __DIR__ . "/../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $minTitleLength = 5;

    if (empty($title)) {
        echo "Musíš vyplnit nadpis";
        die();
    }
    if (empty($content)) {
        echo "Musíš vyplnit obsah";
        die();
    }
    // mb_strlen počítá znaky správně i s háčky a čárkami
    if (mb_strlen($title) < $minTitleLength) {
        echo "Minimální délka nadpisu je: " . $minTitleLength;
        die();
    }

    $statement = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $statement->execute([$title, $content]);

    // Po uložení pošleme uživatele zpět na hlavní stránku
    header("Location: ../../index.php");
    exit;
}
