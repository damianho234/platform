<?php

session_start();

if (isset($_SESSION["user_id"])) {
    
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = "SELECT * FROM user
            WHERE id = {$_SESSION["user_id"]}";
            
    $result = $mysqli->query($sql);
    
    $user = $result->fetch_assoc();

    $id_user = $_SESSION["user_id"];
}

$host = "localhost";
$dbname = "login_db";
$username = "root";
$password = "";

$conn = mysqli_connect(hostname: $host,
                     username: $username,
                     password: $password,
                     database: $dbname);

$sku = $_POST['sku'];
$amount = $_POST['amount'];
$prize = $_POST['prize'];
$year = date("Y");
$quarter = date("m");
switch($quarter)
{
    case 1:
    case 2:
    case 3:
        $quarter = 4;
        break;
    case 4:
    case 5:
    case 6:
        $quarter = 1;
        break;
    case 7:
    case 8:
    case 9:
        $quarter = 2;
        break;
    case 10:
    case 11:
    case 12:
        $quarter = 3;
        break;
}
switch($_POST['channel'])
{
    case 1:
        $sql = "INSERT INTO `professional_sales` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
    case 2:
        $sql = "INSERT INTO `pharmacy_sales` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
    case 3:
        $sql = "INSERT INTO `b2c` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
    case 4:
        $sql = "INSERT INTO `b2b` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
    case 5:
        $sql = "INSERT INTO `third_part` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
    case 6:
        $sql = "INSERT INTO `other` (`user_id`, `quarter`, `year`, `sku`, `amount`, `prize`) 
        VALUES ('$id_user', '$quarter', '$year', '$sku', '$amount', '$prize')";
        break;
}

$run = mysqli_query($conn,$sql);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <title>Dane</title>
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
            </br>

<?php
if($run)
{
    echo "Dane dodane poprawnie";
    $host = "localhost";
    $dbname = "login_db";
    $username = "root";
    $password = "";
    $conn = mysqli_connect(hostname: $host, username: $username, password: $password, database: $dbname);

    $x = $_SESSION["user_id"];

    $sql = "INSERT INTO `logs` (`id`, `date`, `type`) 
        VALUES ('$x', now(), 'data_entry')";
            
    $run = mysqli_query($conn,$sql);
    mysqli_close($conn);
}
else
{
    echo "Dane nie zostały dodane. Spróbuj ponownie";
}

?>
</body>
</html>