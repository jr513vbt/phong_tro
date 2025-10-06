<?php
	echo "<pre>";
    session_status();
    session_start();    
    require_once('../connect.php');
    header('Content-Type: text/html; charset=UTF-8');

    // print_r($_POST);
    // $conn = mysqli_connect("localhost", "root", "", "phong_tro");

    // $dp_id = "";

    $tk_id   = $_SESSION['TK_ID'];
    $p_id   = $_GET['P_ID'];
    
    $sqlDp = "SELECT *
                FROM phong
                JOIN loaiphong ON phong.P_LOAIPHONG = loaiphong.LP_ID
                JOIN kieuphong ON phong.P_KIEUPHONG = kieuphong.KP_ID
                JOIN trangthai ON phong.P_TT = trangthai.TT_ID
                JOIN giaphong ON phong.P_ID = giaphong.GP_P
                JOIN nhatro ON phong.P_NT = nhatro.NT_ID
                WHERE phong.P_ID = '$_GET[P_ID]'";
    $resultDp = mysqli_query($conn, $sqlDp); 
    while ($rowDp = mysqli_fetch_assoc($resultDp)){
        $gp_gia = $rowDp['GP_GIA'];
        $nt_id = $rowDp['NT_ID'];
        // $dp_thoidiem = $rowDp['DP_THOIDIEM'];
        $now = date("Y-m-d");
    }
    
    $sqlUser = "SELECT * FROM khachhang
                    JOIN taikhoan ON khachhang.TK_USER = taikhoan.TK_USER
                    WHERE taikhoan.TK_ID = $tk_id";
    $resultUser = mysqli_query($conn, $sqlUser); 
    while ($rowUser = mysqli_fetch_assoc($resultUser)){
        $tk = $rowUser['TK_USER'];
        $kh_id = $rowUser['KH_ID'];
    }

    // $sqlKh = "SELECT * FROM khachhang WHERE TK_USER = $tk";
    // $resultKh = mysqli_query($conn, $sqlKh); 
    // while ($rowKh = mysqli_fetch_assoc($resultKh)){
    //     $kh_id = $rowKh['KH_ID'];
    // }
   
    $addDp = mysqli_query( $conn,
        "   INSERT INTO datphong (
                DP_ID,
                KH_ID,
                P_ID,
                DP_GIA,
                DP_THOIDIEM
            )
            VALUE (
                'NULL',
                '{$kh_id}',
                '{$p_id}',
                '{$gp_gia}',
                '{$now}'
            ) ");

    $upStatus = mysqli_query( $conn,
        "UPDATE phong 
                SET P_TT = 1 WHERE P_ID = '{$p_id}';
        ");

    $tk_id = $_SESSION['TK_ID'];
    $now = date("Y-m-d");
    $action = "addBooking";
    $note = "NT:".$nt_id.", P_ID:".$p_id;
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

                
    if ($addDp && $upStatus && $sqlLogs) {
        header('Location: ../index.php');
    }
    else
        echo "Có lỗi xảy ra trong quá trình. <a href='../index.php'>Thử lại?</a>";


?>