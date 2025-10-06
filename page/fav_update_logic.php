<?php
    echo "<pre>";	
    print_r($_POST);
    require_once('../connect.php');
    header('Content-Type: text/html; charset=UTF-8');

    $tk_id = $_SESSION['TK_ID'];
    $now = date("Y-m-d");

    $nt_id = $_POST['nt_id'];
    $tk_id = $_POST['tk_id'];
    $isFav = $_POST['isFav'];

    $sqlUpdate = mysqli_query($conn, 
     "   UPDATE yeuthich
                    SET IS_FAV = $isFav
                    WHERE NT_ID = $nt_id AND TK_ID = $tk_id;"
    );

    if ($isFav){
    $action = "addFavorite";
    $note = "NT:".$nt_id;
    $sqlLogs = mysqli_query($conn, 
    "   INSERT INTO logs (
                LOGS_ID,
                TK_ID,
                LOGS_ACTION,
                LOGS_NOTE,
                LOGS_TIME
            )
            VALUE (
                'NULL',
                '{$tk_id}',
                '{$action}',
                '{$note}',
                '{$now}'
            ) ");

    if ($sqlUpdate && $sqlLogs) {
        header('Location: ../index.php');
    }
    else
        echo "Có lỗi xảy ra trong quá trình. <a href='../index.php'>Thử lại?</a>";
    } else {
        if ($sqlUpdate) {
            header('Location: ../index.php');
        }
        else
            echo "Có lỗi xảy ra trong quá trình. <a href='../index.php'>Thử lại?</a>";
    }

?>