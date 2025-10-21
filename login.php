<?php

$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = sprintf("SELECT * FROM user
                    WHERE email = '%s'",
                   $mysqli->real_escape_string($_POST["email"]));
    
    $result = $mysqli->query($sql);
    
    $user = $result->fetch_assoc();
    
    if ($user) {
        
        if (password_verify($_POST["password"], $user["password_hash"])) {
            
            session_start();
            
            session_regenerate_id();
            
            $_SESSION["user_id"] = $user["id"];

            $_SESSION["level"] = $user["level"];

            $x = $_SESSION["user_id"];

            $globalLevel = $_SESSION["level"];
            
            $host = "localhost";
            $dbname = "login_db";
            $username = "root";
            $password = "";

            $conn = mysqli_connect(hostname: $host, username: $username, password: $password, database: $dbname);

            $sql = "INSERT INTO `logs` (`id`, `date`, `type`) 
                    VALUES ('$x', now(), 'login')";
            
            $run = mysqli_query($conn,$sql);

            mysqli_close($conn);

            header("Location: index.php");
            exit;
        }
    }
    
    $is_invalid = true;
}

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <title>Zaloguj się</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alan+Sans:wght@300..900&display=swap" rel="stylesheet">
</head>
<body>
    <div id="container">
    <header id="login">
        <h1>Zaloguj się</h1>
    </header>
    <?php if ($is_invalid): ?>
        <br><em>Zły login lub hasło</em><br>
    <?php endif; ?>
    
    <form method="post" id="form">
        <label for="email">email<br></label>
        <input type="email" name="email" id="email"
               value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
                <br><br>
        <label for="password">Hasło<br></label>
        <input type="password" name="password" id="password">
                <br>
        <br><button>Zaloguj się</button>
    </form>

    <br><br><a href="forgot-password.php" class="tilelink3">Zapomniałeś hasła?</a>
    </div>
</body>
</html>