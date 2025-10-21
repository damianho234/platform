<?php
    session_start();
    if($_SESSION["level"]!=3)
    {
        header("Location: index.php");
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <title>Budżet</title>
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
    <h2>Budżet na przyszły rok</h2>
    <form action="process-budget.php" method="post" id="process-data" novalidate>
        <table class="table table-dark table-striped">
        <tr>
            <th>Kwartał</th>
            <th>Budżet na kwartał</th>
        </tr>
        <tr>
                <td>
                <div>
                    <Select Name="quartal" Size="1">
                        <Option Value="1">1. Kwartał</Option>
                        <Option Value="2">2. Kwartał</Option>
                        <Option Value="3">3. Kwartał</Option>
                        <Option Value="4">4. Kwartał</Option>
                    </Select>
                </div>
                </td>
                <td>
                <div>
                    <input type="int" id="budget" name="budget">
                </div>
                </td>
        </tr>
        </table>
        <br><br><button>Wyślij</button>
    </form>
        <br>
        <a href="index.php" class="tilelink3">Powrót</a>
            </br></br>
            <?php
            $sum = 0;
            $x = 0;
            $dbase = array("professional_sales", "pharmacy_sales", "b2b", "b2c", "third_part", "other");
            $conn = mysqli_connect("localhost","root","","login_db");
            $a = $_SESSION["user_id"];
            $sq = "SELECT id FROM user WHERE (user_boss = $a)";
            $resul = mysqli_query($conn,$sq);
            while($ro=mysqli_fetch_assoc($resul))
            {
                $d = date('Y');
                $c =  $dbase[$x];
                $id = $ro['id'];
                $sql = "SELECT user_id, amount, prize FROM $c WHERE ((user_id = $id) AND (year = $d))";
                $result = mysqli_query($conn,$sql);
                while($row=mysqli_fetch_assoc($result))
                {   
                    $sum = $sum + ($row['prize'] * $row['amount']);
                }
                $x++;
            }
            echo "Całkowita sprzedaż z tego roku: ".$sum; ?></br><?php

            $sql = "SELECT year, budget FROM budget WHERE user_id = $a";
            $result = mysqli_query($conn,$sql);
            $sum =  0;
            while($row=mysqli_fetch_assoc($result))
            {   
                 $sum = $sum + $row['budget'];
            }
            echo "Budżet na ten rok: ".$sum;

            $sql = "SELECT quartal, year, budget FROM budget WHERE user_id = $a";
            $result = mysqli_query($conn,$sql);

            ?>

            <table class="table table-dark table-striped">
            <tr>
                <th>Kwartał</th>
                <th>Rok</th>
                <th>Budżet</th>
            </tr>

            <?php

            while($row=mysqli_fetch_assoc($result))
            {
                ?>
                <tr>
                    <td>
                        <?php echo $row['quartal']?>
                    </td>
                    <td>
                        <?php echo $row['year']?>
                    </td>
                    <td>
                        <?php echo $row['budget']?>
                    </td>
                </tr>
                <?php
            }
            mysqli_close($conn);
            ?>
</body>
</html>