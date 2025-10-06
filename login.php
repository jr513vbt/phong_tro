<!DOCTYPE html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="./img/logo.jpg" >
  <title>Website cho thuê trọ</title>
  <link rel="stylesheet" type="text/css" href="./assets/css/fontawesome.all.min.css">
  <link rel="stylesheet" type="text/css" href="./assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="./assets/css/login.css">
  <link rel="stylesheet" href="./assets/css/index.css">
</head>

<body style="background-color: #FAF4E9;">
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
      <div class="box-root flex-flex flex-direction--column" style="min-height: 100vh;flex-grow: 1;">
        <div class="loginbackground box-background--white padding-top--64">
          <div class="loginbackground-gridContainer">
            <div class="box-root flex-flex" style="grid-area: top / start / 8 / end;">
              <div class="box-root"
                style="background-image: linear-gradient(white 0%, rgb(79, 154, 204) 33%); flex-grow: 1;">
              </div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 4 / 2 / auto / 5;">
              <div class="box-root box-divider--light-all-2 animationLeftRight tans3s" style="flex-grow: 1;"></div>
            </div>
          
            <div class="box-root flex-flex" style="grid-area: 7 / start / auto / 4;">
              <div class="box-root box-background--blue animationLeftRight" style="flex-grow: 1;"></div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 8 / 4 / auto / 6;">
              <div class="box-root box-background--red animationLeftRight tans3s" style="flex-grow: 1;"></div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 2 / 15 / auto / end;">
              <div class="box-root box-background--cyan200 animationRightLeft tans4s" style="flex-grow: 1;"></div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 3 / 14 / auto / end;">
              <div class="box-root box-background--blue animationRightLeft" style="flex-grow: 1;"></div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 4 / 17 / auto / 20;">
              <div class="box-root box-background--red100 animationRightLeft tans4s" style="flex-grow: 1;"></div>
            </div>
            <div class="box-root flex-flex" style="grid-area: 5 / 14 / auto / 17;">
              <div class="box-root box-divider--light-all-2 animationRightLeft tans3s" style="flex-grow: 1;"></div>
            </div>
          </div>
        </div>
		
        <div class="box-root padding-top--24 flex-flex flex-direction--column" style="flex-grow: 1; z-index: 9;">
          <div class="box-root padding-top--48 padding-bottom--24 flex-flex flex-justifyContent--center">
            <h1><a style="color: red; font: arial; ;" href="index.php" rel="dofollow">Chào mừng!!</a></h1>
          </div>
          <div class="formbg-outer">
            <div class="formbg">
              <div class="formbg-inner padding-horizontal--48">
                <span class="padding-bottom--15">Đăng nhập tài khoản của bạn</span>
                <form id="stripe-login" method="post" action="page/login_logic.php">
                  <div class="field padding-bottom--24">
                    <label for="user">Tài khoản</label>
                    <input type="user" name="user">
                  </div>
                  <div class="field padding-bottom--24">
                    <div class="grid--50-50">
                      <label for="password">Mật khẩu</label>
                      <div class="reset-pass">
                        <a href="#">Quên mật khẩu?</a>
                      </div>
                    </div>
                    <input type="password" name="password">
                  </div>
                  <div class="field padding-bottom--24">
                    <input type="submit" name="submit" value="Continue">
                  </div>
                  <div>
                    <a>Bạn chưa có tài khoản?</a>
                    <a href='signup.php'>Đăng ký</a>
                  </div>
                </form>
              </div>
            </div>
            <div class="footer-link padding-top--24">
              <div class="listing padding-top--24 padding-bottom--24 flex-flex center-center">
                <span style="text-align: center;"><a href="#">© Website cho thuê trọ</a></span>
                <span style="text-align: center;"><a href="#">Quyền riêng tư và điều khoản</a></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <div
      class="d-flex bd-highlight justify-content-between align-items-center p-2">
      <div class="bd-highlight"></div>
      <div class="bd-highlight align-self-center">
        <div class="d-flex bd-highlight">
          <div class="d-flex bd-highlight">
            <div class="bd-highlight">
              <div class="flex-grow-1 ms-3" style="color:black">© Copyrights 2022</div>
            </div>
          </div>
        </div>
      </div>      
	  
    </div>

</body>

</html>