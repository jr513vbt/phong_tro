<?php
	echo "<pre>";
    session_status();
    session_start();    
    require_once('../connect.php');
    header('Content-Type: text/html; charset=UTF-8');

    print_r($_POST);

    $nt_id   = $_POST['nt_id'];
    $tk_id   = $_POST['tk_id'];
    $content   = $_POST['content'];
    $rate   = $_POST['rate'];
    $day   = $_POST['day'];
   
    $addCmt = mysqli_query( $conn,
        "   INSERT INTO binhluan (
                BL_NT,
                BL_TK,
                BL_NOIDUNG,
                BL_DANHGIA,
                BL_NGAY
            )
            VALUE (
                '{$nt_id}',
                '{$tk_id}',
                '{$content}',
                '{$rate}',
                '{$day}'
            ) ");
                
    if ($addCmt) {
        //echo "Quá trình bình luận đánh giá thành công. <a href='index.php' >Đến trang chủ!</a>";
        header('Location: ../index.php');
    }
    else
        echo "Có lỗi xảy ra trong quá trình. <a href='./index.php'>Thử lại?</a>";


?>