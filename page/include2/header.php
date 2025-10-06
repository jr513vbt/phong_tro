
<header>
    <nav class="navbar" style="background-color: #e3f2fd;">
      <a href="../index.php" class="nav-brand">
        <img style="width: 60px; height: 60px;"
            src="../img/logo.jpg"
            alt="Logo" />  
      Trang chủ</a>
      <ul class="nav-links">
                    <?php
                    //session_status();
                    session_start();
                    require_once('../connect.php');
                    
                    // Kiểm tra người dùng đã đăng nhập hay chưa
                    if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                      // Hiển thị button đăng xuất
                      $tenNguoiDung = $_SESSION['TK_USER'];
                      $idNguoiDung = $_SESSION['TK_ID'];
                      echo '<li><a href="fav.php" style="color: #f15a5a; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">';
                      echo '<i class="fas fa-heart"></i> Yêu thích </a></li>';

                      $quyen = $_SESSION['QUYEN_ID'];
                      if($quyen == 1){            
                        $_SESSION['login_ad'] = 'ok';
                        echo '<a href="../nhatro/admin/index.php';
                        echo '">';  
                      }
                      if($quyen == 2){
                        $_SESSION['login_ct'] = 'ok';
                        echo '<a href="../nhatro/chutro/index.php';
                        echo '">';              
                      }
                      if($quyen == 3){
                        $_SESSION['login_kh'] = 'ok';
                        echo '<a href="../nhatro/khachhang/index.php';
                        echo '">';  
                      }          
                      
                      echo '<li style="color: #000; padding: 1em 1em; border: 1px solid #635454; ">';
                      echo "<span> Xin chào, $tenNguoiDung </span>";
                      echo '<br>';
                      echo "<span> Mã tài khoản: $idNguoiDung </span>";
                      echo '</li>';
                      echo '</a>';
                      echo '<li><a id="logout-btn" href="logout.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng xuất</a></li>';
                    } else {
                      // Hiển thị button đăng nhập và đăng ký
                      echo '<li><a id="login-btn" href="../login.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng nhập</a></li>';
                      echo '<li><a id="signup-btn" href="../signup.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng ký</a></li>';
                    }
                    ?>
      </ul>
    </nav>
  </header>
