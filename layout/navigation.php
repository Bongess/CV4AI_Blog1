<div class="container">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-0">
            <a class="navbar-brand" href="<?php echo $cesta; ?>index.php">Blog<span>.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $cesta; ?>index.php">Příspěvky</a>
                    </li>

                    <?php
                    if(isset($_SESSION["username"])) {
                        echo('
                        <li class="nav-item">
                            <a class="nav-link" href="'.$cesta.'dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                '.htmlspecialchars($_SESSION["username"]).'
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="'.$cesta.'logout.php">Odhlásit se</a></li>
                            </ul>
                        </li>
                        ');
                    }else{
                        echo ('
                        <li class="nav-item">
                            <a class="nav-link" href="'.$cesta.'login.php">Přihlášení</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="'.$cesta.'register.php">Registrace</a>
                        </li>
                    ');
                    }
                    ?>


                </ul>
                <form class="d-flex" role="search" action="<?php echo $cesta; ?>index.php">
                    <input class="form-control me-2" type="search" placeholder="Hledat" aria-label="Hledat">
                    <button class="btn btn-outline-success" type="submit">Hledat</button>
                </form>
            </div>
        </div>
    </nav>
</div>
