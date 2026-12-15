<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Cesta do hlavní složky blogu (soubory ve form_control mají "../../")
$cesta = $cesta ?? "";
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog - 4AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,800;9..144,900&family=IBM+Plex+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link href="<?php echo $cesta; ?>style.css?v=5" rel="stylesheet">
</head>
<body>