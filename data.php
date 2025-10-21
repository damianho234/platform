<?php
    session_start();
    if($_SESSION["level"]!=2)
    {
        header("Location: index.php");
    }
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
            </br></br>
    <?php
    $y = date('Y');
    $k = date('m');
    switch($k)
    {
    case 1:
    case 2:
    case 3:
        $k = 4;
        break;
    case 4:
    case 5:
    case 6:
        $k = 1;
        break;
    case 7:
    case 8:
    case 9:
        $k = 2;
        break;
    case 10:
    case 11:
    case 12:
        $k = 3;
        break;
    }
    if($k==4)
    {
        $y--;
    }
    echo "Wprowadź dane dla: $k. kwartału $y roku";
    ?>
    </br></br>
    <form action="process-data.php" method="post" id="process-data" novalidate>
        <table class="table table-dark table-striped">
        <tr>
            <th>Kanał sprzedaży</th>
            <th>Numer SKU</th>
            <th>Ilość</th>
            <th>Cena</th>
        </tr>
        <tr>
                <td>
                <div>
                    <Select Name="channel" Size="1">
                        <Option Value="1">Professional Sales</Option>
                        <Option Value="2">Pharmacy Sales</Option>
                        <Option Value="3">E-commerce sales B2C</Option>
                        <Option Value="4">E-commerce sales B2B</Option>
                        <Option Value="5">Third part</Option>
                        <Option Value="6">Other</Option>
                    </Select>
                </div>
                </td>
                <td>
                <div>
                    <input type="text" id="sku" name="sku">
                </div>
                </td>
                <td>
                <div>
                    <input type="int" id="amount" name="amount">
                </div>
                </td>
                <td>
                <div>
                    <input type="float" id="prize" name="prize">
                </div>
                </td>
        </tr>
        </table>
        <br><br><button>Wyślij</button>
    </form>
        <br>
        <a href="index.php" class="tilelink3">Powrót</a>
    </div>
</body>
</html>