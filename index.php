<?php
require_once __DIR__ . "/config/db.php";

$statement = $pdo->query("SELECT * FROM posts");
$prispevky = $statement->fetchAll();

require_once "layout/header.php";
require_once "layout/navigation.php";
?>
    <div class="container mt-3">
        <?php
        if (isset($_SESSION["username"])) {
            echo('<a href="create_post.php" class="btn btn-primary mt-2 mb-4">Přidat příspěvek</a>');
        }
        ?>
        <?php
        foreach ($prispevky as $prispevek) {
            // htmlspecialchars – případné HTML v příspěvku se vypíše jako text, ne jako kód
            echo('
            <div class="post mb-4">
                <div class="card" style="width: 100%">
                    <div class="card-body">
                        <div class="post-num">' . str_pad($prispevek["id"], 2, "0", STR_PAD_LEFT) . '</div>
                        <div class="post-text">
                        <h5 class="card-title"><a href="show_post.php?id=' . $prispevek["id"] . '">' . htmlspecialchars($prispevek["title"]) . '</a></h5>
                        <p class="card-text">' . nl2br(htmlspecialchars($prispevek["content"])) . '</p>
                        <a href="show_post.php?id=' . $prispevek["id"] . '" class="btn btn-outline-primary">Číst</a>
                        <a href="edit_post.php?id=' . $prispevek["id"] . '" class="btn btn-warning">Editovat</a>
                        <a href="form_control/post/delete.php?id=' . $prispevek["id"] . '" class="btn btn-danger" onclick="return confirm(\'Opravdu smazat?\')">Smazat</a>
                        </div>
                    </div>
                </div>
            </div>
            ');
        }
        ?>
    </div>
<?php
require_once "layout/footer.php";
