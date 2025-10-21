<?php
    session_start();
    if($_SESSION["level"]!==3)
    {
        header("Location: index.php");
    }
?>
<?php
if(!session_id())
{
    session_start();
}

include_once 'database.php';

if(!empty($_SESSION['response']))
{
    $status = $_SESSION['response']['status'];
    $statusMsg = $_SESSION['response']['msg'];
    unset($_SESSION['response']);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <title>Sprzedaż za zeszły rok</title>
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
    <h2>Zakupy w poprzednim roku</h2>
    
    <?php if(!empty($statusMsg)){ ?>
    <div class="col-xs-12">
        <div class="alert alert-<?php echo $status; ?>"><?php echo $statusMsg; ?></div>
    </div>
    <?php } ?>
    
        <br>
        <a href="import.php" class="tilelink3">Powrót</a>
            </br></br>
            <?php
            $conn = mysqli_connect("localhost","root","","login_db");
            $a = $_SESSION["user_id"];
            $sql = "SELECT quartal, year, budget FROM budget WHERE user_id = $a";

            $result = mysqli_query($conn,$sql);
            mysqli_close($conn);
            ?>
</body>
</html>