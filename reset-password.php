<?php

$token = $_GET["token"];

$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM user
        WHERE reset_token_hash = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <title>Resetowanie hasła</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alan+Sans:wght@300..900&display=swap" rel="stylesheet">
</head>
<body>
    <header id="up">
        <a href="index.php" class="tilelink2"><h1>Platforma</h1></a>
    </header> 
        <?php session_start(); ?>
        <nav class="navbar navbar-dark navbar-expand-lg">
            <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainmenu" aria-controls="mainmenu" aria-expanded="false" aria-label="Toggle Navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainmenu" > 
                <ul class="navbar-nav">
                <?php
                if($_SESSION["level"]==5)
                {
                    ?>
                    <li class="nav-item"><a class="nav-link" href="signup.php">Dodaj konto</a></li>
                    <li class="nav-item"><a class="nav-link" href="delete.php">Lista kont</a></li>         
                    <li class="nav-item"><a class="nav-link" href="logs.php">Logi</a></li>
                    <?php
                }
                else if($_SESSION["level"]==4)
                {
                    ?>
                    <li class="nav-item"><a class="nav-link" href="signup.php">Dodaj konto</a></li>
                    <li class="nav-item"><a class="nav-link" href="delete.php">Lista kont</a></li>
                    <li class="nav-item"><a class="nav-link" href="logs.php">Logi</a></li>
                    <?php
                }
                else if($_SESSION["level"]==3)
                {
                    ?>
                    <li class="nav-item"><a class="nav-link" href="show-data.php">Dane</a></li>
                    <li class="nav-item"><a class="nav-link" href="import.php">Zakupy</a></li>
                    <li class="nav-item"><a class="nav-link" href="show-lys.php">Pokaż zakupy</a></li>
                    <li class="nav-item"><a class="nav-link" href="budget.php">Budget</a></li>
                    <?php
                }
                else if($_SESSION["level"]==2)
                {
                    ?>
                    <li class="nav-item"><a class="nav-link" href="data.php">Wprowadź dane</a></li>
                    <li class="nav-item"><a class="nav-link" href="show-data.php">Dane</a></li>
                    <li class="nav-item"><a class="nav-link" href="new-clients.php">Nowi klienci</a></li> 
                    <?php
                }
                else if($_SESSION["level"]==1)
                {
                    ?>

                    <?php
                }
                ?>
                
                <li class="nav-item"><a class="nav-link" href="logout.php">Wyloguj się</a></li>
                </ul>
            </div>
            </div>
        </nav>

    <h1>Reset Password</h1>

    <form method="post" action="process-reset-password.php">

        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <label for="password">New password</label>
        <input type="password" id="password" name="password">

        <label for="password_confirmation">Repeat password</label>
        <input type="password" id="password_confirmation"
               name="password_confirmation">

        <button>Send</button>
    </form>

</body>
</html>