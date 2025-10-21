<?php
    session_start();
    if(($_SESSION["level"]!=3) && ($_SESSION["level"]!=2))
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
        <br><a href="index.php" class="tilelink3">Powrót</a><br>
        <br><br>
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
            echo "Suma wszystkich sprzedanych w tym roku: ". $sum;
            ?></br><?php
            $x = 0;
            $sum = 0;
            while($ro=mysqli_fetch_assoc($resul))
            {
                $d = date('Y')-1;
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
            echo "Suma wszystkich sprzedanych w poprzednim roku: ". $sum;
        ?>
        </br></br>
        <form name="show" action="" method="post">
            <Select Name="channel" Size="1">
                <Option Value="1">Professional Sales</Option>
                <Option Value="2">Pharmacy Sales</Option>
                <Option Value="3">E-commerce sales B2C</Option>
                <Option Value="4">E-commerce sales B2B</Option>
                <Option Value="5">Third part</Option>
                <Option Value="6">Other</Option>
            </Select>
        </br></br>
            <button>Pokaż</button>
        </form>
            </br>
        <?php
        
        if(isset($_POST['channel']))
        {
            switch($_POST['channel'])
            {
            case 1:
                $base='professional_sales';
                break;
            case 2:
                $base="pharmacy_sales";
                break;
            case 3:
                $base="b2c";
                break;
            case 4:
                $base="b2b";
                break;
            case 5:
                $base="third_part";
                break;
            case 6:
                $base="other";
                break;
            }
        }
        ?>
        <table class="table table-dark table-striped">
            <tr>
                <th>ID dodającego</th>
                <th>SKU</th>
                <th>Ilość</th>
                <th>Cena</th>
            </tr>
        <?php
        if(isset($base))
        {
            echo $base;
            if($_SESSION["level"]==2)   
            {
                $sql = "SELECT user_id, sku, amount, prize FROM $base WHERE (user_id = $a)";
                $result = mysqli_query($conn,$sql);
                while($row=mysqli_fetch_assoc($result))
                {
                ?>
                <tr>
                    <td>
                        <?php echo $row['user_id']?>
                    </td>
                    <td>
                        <?php echo $row['sku']?>
                    </td>
                    <td>
                        <?php echo $row['amount']?>
                    </td>
                    <td>
                        <?php echo $row['prize']?>
                    </td>
                </tr>
                <?php
                }
                mysqli_close($conn);
            }
            else
            {
                $sq = "SELECT id FROM user WHERE (user_boss = $a)";
                $resul = mysqli_query($conn,$sq);
                while($ro=mysqli_fetch_assoc($resul))
                {
                    $id = $ro['id'];
                    $sql = "SELECT user_id, sku, amount, prize FROM $base WHERE (user_id = $id)";
                    $result = mysqli_query($conn,$sql);
                    while($row=mysqli_fetch_assoc($result))
                    {   
                    ?>
                    <tr>
                        <td>
                            <?php echo $row['user_id']?>
                        </td>
                        <td>
                            <?php echo $row['sku']?>
                        </td>
                        <td>
                            <?php echo $row['amount']?>
                        </td>
                        <td>
                            <?php echo $row['prize']?>
                        </td>
                    </tr>
                    <?php
                    }
                }
                mysqli_close($conn);
            }
        }
            ?>
</body>
</html>