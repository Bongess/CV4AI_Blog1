<?php
require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/layout/message.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    zprava("", "Chybí ID příspěvku.");
}
$statement = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$statement->execute([$_GET["id"]]);
$row = $statement->fetch();
if (!$row) {
    zprava("", "Příspěvek neexistuje.");
}

require_once "layout/header.php";
require_once "layout/navigation.php";
?>
<div class="container mt-3">
    <div class="card">
        <div class="card-body">
            <h1 class="card-title"><?= htmlspecialchars($row["title"]) ?></h1>
            <p class="card-text"><?= nl2br(htmlspecialchars($row["content"])) ?></p>
            <a href="index.php" class="btn btn-secondary">Zpět na příspěvky</a>
            <a href="edit_post.php?id=<?= $row["id"] ?>" class="btn btn-warning">Editovat</a>
        </div>
    </div>
</div>
<?php require_once "layout/footer.php"; ?>
