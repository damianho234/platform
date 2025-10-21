<?php
    session_start();
    if($_SESSION["level"]!=3)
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

$res_status = $res_msg = '';
if(isset($_POST['importSubmit']))
{
    $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-calues', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel');
    if(!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $csvMimes))
    {
        if(is_uploaded_file($_FILES['file']['tmp_name']))
        {
            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');
            fgetcsv($csvFile);
            while(($line = fgetcsv($csvFile)) !== FALSE)
            {
                $_SESSION['czesc'] = "while";
                $line_arr = !empty($line)?array_filter($line):'';
                if(!empty($line_arr))
                {
                    $_SESSION['czesc'] = "dziala";
                    $sku = trim($line_arr[1]);
                    $amount = trim($line_arr[2]);
                    $prize = trim($line_arr[3]);
                    $x = $_SESSION["user_id"];
                    $year = date("Y")-1;;
                    $quarter = trim($line_arr[0]);

                    $mysqli->query("INSERT INTO `last_year_sales` (`user_id`, `quartal`, `year`, `sku`, `amount`, `prize`)
                    VALUES ('$x', '.$quarter.', '$year', '$sku', '.$amount.', '$prize')");
                }
                
            }
            fclose($csvFile);

            $res_status = 'success';
            $res_msg = 'Dane zaimportowane poprawnie.';
        }
        else
        {
            $res_status = 'danger';
            $res_msg = 'Coś poszło nie tak, spróbuj ponownie.';    
        }
    }
    else
    {
        $res_status = 'danger';
        $res_msg = 'Coś poszło nie tak, spróbuj ponownie.';    
    }
    $_SESSION['response'] = array(
        'status' => $res_status,
        'msg' => $res_msg);
}

header("Location: last-year-sales.php");
exit();
?>