<?php
  echo "<pre>";	
  // print_r($_POST);
  require_once('../connect.php');
  header('Content-Type: text/html; charset=UTF-8');

  $username = trim($_POST['user']);
  $password = trim($_POST['password']);

  $dangnhap = mysqli_query($conn, 
  "SELECT * FROM taikhoan WHERE TK_USER = '$username' AND TK_PASS = '$password'
  ");
  if ($dangnhap->num_rows > 0) {
      echo "Đăng nhập thành công! <a href='../index.php' >Đến trang chủ!</a>";
      if (session_status() == PHP_SESSION_NONE)
        session_start();
        $row = $dangnhap->fetch_assoc();
          //$_SESSION['TK_PASS'] = $row['TK_PASS'];
          //print_r($_SESSION);
          $tk_id = $row['TK_USER'];
          $admin = '0';
          if ($row['QUYEN_ID'] == $admin){            
            $_SESSION['login_us'] = 'ok';
            $_SESSION['TKH_TEN'] = $tk_id;
            header('Location: ../nhatro/admin/index.php');
          }
          else{
            $_SESSION['TK_ID'] = $row['TK_ID'];
            $_SESSION['TK_USER'] = $row['TK_USER'];
            $_SESSION['QUYEN_ID'] = $row['QUYEN_ID'];
            header('Location: ../index.php');
          }
    } else {
      echo "Đăng nhập thất bại. Vui lòng kiểm tra lại tên đăng nhập và mật khẩu. <a href='../login.php'>Thử lại</a>";
      //header('Location: login.php');
    }

?>