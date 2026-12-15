<?php
// Vypíše hlášku v rozvržení blogu s tlačítkem zpět a ukončí skript
// $cesta = cesta do hlavní složky, $odkaz = kam vede tlačítko, $typ = danger / success
function zprava($cesta, $text, $odkaz = "index.php", $typ = "danger") {
    require __DIR__ . "/header.php";
    require __DIR__ . "/navigation.php";
    echo('
    <div class="container mt-4">
        <div class="alert alert-'.$typ.'">'.$text.'</div>
        <a href="'.$cesta.$odkaz.'" class="btn btn-light">Zpět</a>
    </div>
    ');
    require __DIR__ . "/footer.php";
    die();
}
