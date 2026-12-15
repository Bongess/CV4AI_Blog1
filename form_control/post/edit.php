<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../../layout/message.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $content = $_POST["content"];
    $minTitleLength = 5;

    // id jde do odkazu Zpět, proto musí být číslo
    if (!is_numeric($id)) {
        zprava("../../", "Neplatné ID příspěvku.", "index.php");
    }
    if (empty($title)) {
        zprava("../../", "Musíš vyplnit nadpis", "edit_post.php?id=" . $id);
    }
    if (empty($content)) {
        zprava("../../", "Musíš vyplnit obsah", "edit_post.php?id=" . $id);
    }
    // mb_strlen počítá znaky správně i s háčky a čárkami
    if (mb_strlen($title) < $minTitleLength) {
        zprava("../../", "Minimální délka nadpisu je: " . $minTitleLength, "edit_post.php?id=" . $id);
    }

    $statement = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $statement->execute([$title, $content, $id]);

    header("Location: ../../index.php");
    exit;
}
