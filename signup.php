<!DOCTYPE html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="./img/logo.jpg">
  <title>Website cho thuê trọ</title>
  <link rel="stylesheet" type="text/css" href="./assets/css/fontawesome.all.min.css">
  <link rel="stylesheet" type="text/css" href="./assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="./assets/css/signup.css">
  <link rel="stylesheet" href="./assets/css/index.css">
  
</head>

<body style="background-image: url('img/bg.gif');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">
<nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: #e3f2fd">
  <header>
  <nav class="navbar" style="background-color: #e3f2fd;">
      <a href="index.php" class="nav-brand">
        <img style="width: 60px; height: 60px;"
            src="img/logo.jpg"
            alt="Logo" />  
      Trang chủ</a>
    </nav>  
  </header>
    </nav>

    <main> <br> <br>
        <div>
            <br><br>
        </div>
        <div class="mt-5 container">
            <form method="post" action="page/signup_save.php" 
                    class="form" onsubmit="return validateForm()">
                <div>
                    <h4>Tài khoảnn</h4>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Tên Đăng Nhập" name="user" value="" required />
                        <div class="input-icon"><i class="fa fa-user"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="password" placeholder="Mật khẩu" id="password1" name="password1" value="" required />
                        <div class="input-icon"><i class="fa fa-key"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="password" placeholder="Nhập lại mật khẩu" id="password2" name="password2" value="" required />
                        <div class="input-icon"><i class="fa fa-key"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Họ" id="kh_ho" name="kh_ho" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-user-tie"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Tên" id="kh_ten" name="kh_ten" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-user-tie"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="date" placeholder="Birthday" id="kh_ngaysinh" name="kh_ngaysinh" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Address" id="kh_diachi" name="kh_diachi" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-location-dot"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Phone number" id="kh_sdt" name="kh_sdt" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-phone"></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Email" id="kh_email" name="kh_email" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-envelope "></i></div>
                    </div>
                    <div class="input-group input-group-icon">
                        <input type="text" placeholder="Giới tính" id="kh_gioitinh" name="kh_gioitinh" value="" required />
                        <div class="input-icon"><i class="fa-solid fa-venus-mars"></i></div>
                    </div>
                    
                </div>
                <div>                    
                <div>
                    <h4>Các điều khoản và điều kiện</h4>
                    <div class="input-group"> 
                        <input id="terms" type="checkbox" required />
                        <label  for="terms">Tôi chấp nhận các điều khoản và điều kiện để đăng ký dịch
                            vụ này và qua đây xác nhận rằng tôi đã đọc chính sách bảo mật.</label>
                    </div>
                </div>
                <div>
                    <input type="submit" name="submit" value="Đăng ký">
                </div>
                <div class="center-center">
                    <a>Bạn đã có tài khoản?</a>
                    <a href='login.php'>Đăng nhập ngay</a>
                  </div>
            </form>
            <script>
                function validateForm() {
                    let password1 = document.getElementById("password1").value;
                    let password2 = document.getElementById("password2").value;
        
                    if (password1 !== password2) {
                        alert("Mật khẩu nhập lại không khớp!");
                        return false;
                    }
        
                    return true;
                }
            </script>
        </div>
    </main>
    
</body>

</html>