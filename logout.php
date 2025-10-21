<?php

session_start();

$host = "localhost";
        $dbname = "login_db";
        $username = "root";
        $password = "";
$conn = mysqli_connect(hostname: $host, username: $username, password: $password, database: $dbname);

$x = $_SESSION["user_id"];

$sql = "INSERT INTO `logs` (`id`, `date`, `type`) 
        VALUES ('$x', now(), 'logout')";
            
        $run = mysqli_query($conn,$sql);

        mysqli_close($conn);

session_destroy();

header("Location: index.php");
exit;