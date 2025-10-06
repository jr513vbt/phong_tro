<?php
	echo "<pre>";
    session_status();
    session_start();    
    require_once('../connect.php');
    header('Content-Type: text/html; charset=UTF-8');

    // print_r($_POST);

    $username   = addslashes($_POST['user']);
    $password   = addslashes($_POST['password1']);
    $kh_ho   = $_POST['kh_ho'];
    $kh_ten   = $_POST['kh_ten'];
    $kh_ngaysinh   = $_POST['kh_ngaysinh'];
    $kh_diachi   = $_POST['kh_diachi'];
    $kh_sdt   = $_POST['kh_sdt'];
    $kh_email   = $_POST['kh_email'];
    $kh_gioitinh   = $_POST['kh_gioitinh'];
    
    /* $password = md5($password);
    print($username); echo'<pre>';
    print($password); echo'<pre>';  // */  
        $check_tk = (mysqli_num_rows(mysqli_query($conn, "select * from taikhoan where TK_USER = '$username' ")) >0);
            
        if ( $check_tk == 0 && $password != NULL ) { 
        $quyen = 3;
        $addUser = mysqli_query( $conn,
        "   INSERT INTO taikhoan (
                TK_USER,
                TK_PASS,
                QUYEN_ID
            )
            VALUE (
                '{$username}',
                '{$password}',
                '{$quyen}'
            ) ");

        if ($addUser) {
            //echo "Quá trình đăng ký thành công. <a href='index.php' >Đến trang chủ!</a>";
            if (session_status() == PHP_SESSION_NONE)
            session_start();
            $dangnhap = mysqli_query($conn, 
            "SELECT * FROM taikhoan WHERE TK_USER = '$username' AND TK_PASS = '$password'" );
            $row = $dangnhap->fetch_assoc();
                $_SESSION['TK_ID'] = $row['TK_ID'];
                $tk_id = $_SESSION['TK_ID'];
                $_SESSION['TK_USER'] = $row['TK_USER'];
                $_SESSION['QUYEN_ID'] = $row['QUYEN_ID'];
                print_r($tk_id);
                //$_SESSION['TK_PASS'] = $row['TK_PASS'];
                print_r($_SESSION);

            $addMember = mysqli_query( $conn,
            "   INSERT INTO khachhang (
                    TK_USER,
                    KH_HO,
                    KH_TEN,
                    KH_NGAYSINH,
                    KH_DIACHI,
                    KH_SDT,
                    KH_EMAIL,
                    KH_GIOITINH
                )
                VALUE (
                    '{$username}',
                    '{$kh_ho}',
                    '{$kh_ten}',
                    '{$kh_ngaysinh}',
                    '{$kh_diachi}',
                    '{$kh_sdt}',
                    '{$kh_email}',
                    '{$kh_gioitinh}'
                ) ");
    
            if($addMember){
                echo "Thêm thành công";
                header('Location: ../index.php');
            }
            else echo "Có lỗi xảy ra trong quá trình đăng ký. <a href='../signup.php'>Thử lại?</a>";
            
		}
        else
            echo "Có lỗi xảy ra trong quá trình đăng ký. <a href='../signup.php'>Thử lại?</a>";
            //  */
            }
        else 
            echo "Tài khoản đang tạo đã tồn tại!! <a href='../signup.php'>Thử lại?</a>";
?>