<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
  <title>Website cho thuê trọ</title>
  <link rel="stylesheet" type="text/css" href="../assets/css/fontawesome.all.min.css">
  <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/index.css">

  <link rel="stylesheet" href="../assets/css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/themify-icons.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body style="background-color: #faffff;"> <br>
  <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: #e3f2fd">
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
                      echo '<a href="info.php ?TK_ID='.$idNguoiDung;
                      echo '">';  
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
  </nav>
  <?php
      include ('../fetch_functions.php');
    ?>
  <form action="search.php" id="searchForm" method="post">
    <div class="search-bar" >
      <label for="city">Thành phố:</label>
      <select id="city" name="city">
        <option value="0" selected>--Chọn Thành phố--</option>
        </select>

      <label for="district">Quận/Huyện:</label>
      <select id="district" name="district" disabled>
        <option value="0" selected>--Chọn Quận/Huyện--</option>
        </select>

      <label for="ward">Phường/Xã:</label>
      <select id="ward" name="ward" disabled>
        <option value="0" selected>--Chọn Phường/Xã--</option>
        </select>

      <label for="gia">Giá:</label>
      <select id="gia" name="gia">
        <option value="0">Tất cả</option>
        <option value="1">Dưới 1 triệu</option>
        <option value="3">1 - 3 triệu</option>
        <option value="5">3 - 5 triệu</option>
        <option value="7">5 - 7 triệu</option>
        <option value="9">Trên 7 triệu</option>
        </select>

      <label for="dien_tich">Diện tích:</label>
      <select id="dien_tich" name="dien_tich">
        <option value="0">Tất cả</option>
        <option value="20">Dưới 20m²</option>
        <option value="50">20 - 50m²</option>
        <option value="80">50 - 80m²</option>
        <option value="90">Trên 80m²</option>
        </select>

        <label for="tt_p">Trạng thái</label>
      <select id="tt_p" name="tt_p">
        <option value="0">Tất cả</option>
        <option value="1">Đã có người đặt</option>
        <option value="2">Chưa có người đặt</option>
        <option value="3">Đã có người ở</option>
        <!-- <option value="3">Đang bảo trì</option> -->
        </select>

      <button type="submit">Tìm kiếm</button>
    </div>
  </form>
  
  <div class="container"> 
      <img style="width: 150px; height: 200px;" src="../img/dungtim.com.gif" alt="Hình ảnh cố định" class="fixed-image-left">
  <div class="container my-5">
  <div class="container">
          <h4 id="topsale_header" class="font-rubik font-size-20 d-flex justify-content-center mt-5">
            Danh sách nhà trọ
          </h4> </div> <hr/>
        <ul class="list-unstyled" style="display: flex; flex-wrap: wrap;">
          <?php
				    $conn = mysqli_connect("localhost", "root", "", "phong_tro");

            $tp_id = isset($_POST['city']) ? $_POST['city'] : '0';
            $qh_id = isset($_POST['district']) ? $_POST['district'] : '0';
            $px_id = isset($_POST['ward']) ? $_POST['ward'] : '0';
            
            $gia = isset($_POST['gia']) ? $_POST['gia'] : '0';
            $dientich = isset($_POST['dien_tich']) ? $_POST['dien_tich'] : '0';
            $status = isset($_POST['tt_p']) ? $_POST['tt_p'] : '0';

            $gia = $gia * 1000000;
            if ($gia >= 10) $gia -=1;
            $gia_min = $gia - 2000000;
            if ($gia_min < 0) $gia_min == 0;
            if ($gia >= 8000000){
              $gia_min = 7000000 - 1;
              $gia = 99000000;
            }

            $dt_min = $dientich - 30;
            if ($dt_min < 0) $gia_min == 0;
            if ($dientich >= 85){
              $dt_min = 80;
              $dientich = 990;
            }
          // print_r($_POST);

            //Tạo câu truy vấn sql
            $sql = "WITH CTE AS (
                        SELECT nhatro.*, phong.*, loaiphong.*, kieuphong.*, trangthai.*, giaphong.*,
                              ROW_NUMBER() OVER (PARTITION BY nhatro.NT_ID ORDER BY phong.P_ID) AS row_num
                        FROM nhatro
                        JOIN phong ON nhatro.NT_ID = phong.P_NT
                        JOIN loaiphong ON phong.P_LOAIPHONG = loaiphong.LP_ID
                        JOIN kieuphong ON phong.P_KIEUPHONG = kieuphong.KP_ID
                        JOIN trangthai ON phong.P_TT = trangthai.TT_ID
                        JOIN giaphong ON phong.P_ID = giaphong.GP_P
                        WHERE 1 ";
                        
            if ($tp_id != '0') {
              $sql .= " AND nhatro.NT_TP = $tp_id";
              if ($qh_id != '0') {
                $sql .= " AND nhatro.NT_QH = $qh_id";
                if ($px_id != '0') {
                  $sql .= " AND nhatro.NT_PX = $px_id";
                }
              }
            }
            if ($gia != '0') {
              $sql .= " AND giaphong.GP_GIA <= $gia AND giaphong.GP_GIA >= $gia_min";
            }
            if ($dientich != '0') {
              $sql .= " AND loaiphong.LP_DIENTICH <= $dientich AND loaiphong.LP_DIENTICH >= $dt_min";
            }
            if ($status != '0') {
              $sql .= " AND trangthai.TT_ID = $status";
            }

            
            $sql .="  
                    )
                    SELECT *
                    FROM CTE
                    WHERE row_num = 1; ";
            $result = mysqli_query($conn, $sql);

            $tk_id = isset($_SESSION['TK_ID']) ? $_SESSION['TK_ID'] : '0';
            $now = date("Y-m-d");
            $action = "searching";
            $note = "TP:".$tp_id.", QH:".$qh_id.", PX:".$px_id ;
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


            while ($row = mysqli_fetch_assoc($result)) {
                $isLiked = false;
                // $isRent = false;
                if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                  $nt_id = $row['NT_ID'];
                  $tk_id = $_SESSION['TK_ID'];
                  $sqlLiked = "SELECT * FROM yeuthich WHERE NT_ID = $nt_id AND TK_ID = $tk_id AND IS_FAV = 1";
                  $resultLiked = mysqli_query($conn, $sqlLiked);
                  $sqlLiked2 = "SELECT * FROM yeuthich WHERE NT_ID = $nt_id AND TK_ID = $tk_id AND IS_FAV = 0";
                  $resultLiked2 = mysqli_query($conn, $sqlLiked2);

                if (mysqli_num_rows($resultLiked) > 0) {
                    $isLiked = true;   
               }
                if (mysqli_num_rows($resultLiked2) <= 0) {
                  $sqlInsert = "INSERT INTO yeuthich (NT_ID, TK_ID, IS_FAV)
                        SELECT $nt_id, $tk_id, 0
                        WHERE NOT EXISTS (
                            SELECT *
                            FROM yeuthich
                            WHERE NT_ID = $nt_id AND TK_ID = $tk_id ); ";
                  mysqli_query($conn, $sqlInsert);
               } }
          ?>

			<li class="card" style="display: inline-block; width: 30%; background-color: #E3F2FD;">
                <div class="card-header">
                <a href="product.php ?NT_ID=<?php echo $row['NT_ID']; ?>"> 
                <img style="width: 500px; height: 500px;"
                      src=" <?php 
                        $tro_id = $row['NT_ID'];
                        $img = "img/phong.jpg";
                        $sqlImage = "SELECT HINH_TEN FROM hinh WHERE HINH_NT = $tro_id LIMIT 1";
                        $resultImage = mysqli_query($conn, $sqlImage);
                        $rowImage = mysqli_fetch_assoc($resultImage);
                        if ($rowImage > 0 ) {
                          $img = $rowImage['HINH_TEN'];
                        } 
                        echo "../".$img;
                            ?>" alt="<?php echo $row['NT_ID']; ?>">
                </a> 
                        <?php 
                          // $LT_ID = $row['NT_LOAITRO'];
                          // $sql2 = "SELECT LT_TEN FROM loaitro WHERE LT_ID = $LT_ID";
                          // $result2 = mysqli_query($conn, $sql2);
                          // while ($row2 = mysqli_fetch_assoc($result2)) 
                          // $LT = $row2['LT_TEN'];
                        ?> 
                        <?php
                          $TP_ID = $row['NT_TP'];
                          $QH_ID = $row['NT_QH'];
                          $PX_ID = $row['NT_PX'];
                          $sqlCity = "SELECT * FROM tinh_tp WHERE TP_ID = $TP_ID";
                          $resultCity = mysqli_query($conn, $sqlCity); 
                          while ($rowCity = mysqli_fetch_assoc($resultCity)) 
                          $TP = $rowCity['TP_TEN'];
                          $sqlDistrict = "SELECT * FROM quanhuyen WHERE QH_ID = $QH_ID";
                          $resultDistrict = mysqli_query($conn, $sqlDistrict);
                          while ($rowDistrict = mysqli_fetch_assoc($resultDistrict)) 
                          $QH = $rowDistrict['QH_TEN'];
                          $sqlWard = "SELECT * FROM phuong_xa WHERE PX_ID = $PX_ID";
                          $resultWard = mysqli_query($conn, $sqlWard);
                          while ($rowWard = mysqli_fetch_assoc($resultWard)) 
                          $PX = $rowWard['PX_TEN'];
                        ?>

                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fa-solid fa-house"></i> <?php echo $row['NT_TEN']; ?></li>
                        <!-- <li><i class="fa-solid fa-layer-group"></i> <?php //echo $LT; ?></li> -->
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $TP; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $QH; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $PX; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $row['NT_DIACHI']; ?></li>
                        <!-- <li><i class="fa-solid fa-people-roof"></i> <?php //echo number_format($row['NT_SONGUOI']); ?> người</li>
                        <li><i class="fa-solid fa-ruler-combined"></i> <?php //echo $row['NT_DIENTICH']; ?> m²</li>
                        <li><i class="fa-solid fa-money-bill-alt"></i> <?php //echo number_format($row['NT_GIA']); ?> VNĐ</li> -->
                        <li><i class="fa-solid fa-user"></i> <?php echo $row['NT_CHU']; ?></li>
                        <li><i class="fa-regular fa-calendar-days"></i> <?php echo $row['NT_NGAYDANG']; ?></li>
                        <!-- <li><i class="fa-solid fa-calendar-days"></i> <?php //echo $row['NT_NGAYHETHAN']; ?></li> -->
                    </ul>                   
                </div>
                    <p style="display: flex; justify-content: flex-start;" >
                         <?php //echo"" .$row['NT_MOTA']; ?> </p>

                        <?php
                        if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                          if ($isLiked == true){ $isFav = 0;
                          ?>
                            <form action="./fav_update_logic.php" method="post">
                              <input type="hidden" name="isFav" value="<?php echo $isFav; ?>">
                              <input type="hidden" name="nt_id" value="<?php echo $nt_id; ?>">
                              <input type="hidden" name="tk_id" value="<?php echo $tk_id; ?>">
                                <button class="btn btn-primary" style="margin: 0 auto; color:#f15a5a;" onclick="like(
                              <?php echo $row['NT_ID']; ?>, this)">
                                  <i class="fas fa-heart <?php echo $isLiked ? 'text-danger' : ''; ?>" ></i> Huỷ ưa thích
                              </button> </form>
                        <?php
                          } else { $isFav = 1;
                          ?>
                            <form action="./fav_update_logic.php" method="post">
                              <input type="hidden" name="isFav" value="<?php echo $isFav; ?>">
                              <input type="hidden" name="nt_id" value="<?php echo $nt_id; ?>">
                              <input type="hidden" name="tk_id" value="<?php echo $tk_id; ?>">
                                <button class="btn btn-primary" style="margin: 0 auto; color:#e3f2fd;" onclick="like(
                              <?php echo $row['NT_ID']; ?>, this)">
                                  <i class="fas fa-heart <?php echo $isLiked ? 'text-danger2' : ''; ?>" ></i> Thêm vào mục ưa thích
                              </button> </form>
                        <?php }} ?>   

            </li>
            <?php } ?>
        </ul>			
    </div>
  </div>

  <div class="fixed-up-on">
        <a href="#"><img src="../img/up.png" style="width: 50px; height: 50px;" alt=""></a>
      </div>

    <footer class="footer-section set-bg bg-dark text-white py-5" style="width: 100%; height: 55%;" data-setbg="../img/footer-bg.jpg">
        <div class="container">
            <div class="footer-text">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="footer-logo">
                        <div class="logo">
                                <a href="#"><img src="../img/logo.jpg" style="width: 100px; height: 100px;" alt=""></a>
                            </div>
                            <p>Subscribe our newsletter gor get notification about new updates.</p>
                            <form action="#" class="newslatter-form">
                                <input type="text" placeholder="Enter your email...">
                                <button type="submit"><i class="fa fa-location-arrow"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-3 offset-lg-1">
                        <div class="footer-widget">
                            <h4 style="color: blue;">Property City</h4>
                            <ul>
                                <li><i class="fa fa-caret-right"></i> <a href="#">Cần Thơ</a></li>
                                <li><i class="fa fa-caret-right"></i> <a href="#">Tp HCM</a></li>
                                <li><i class="fa fa-caret-right"></i> <a href="#">Lâm Đồng</a></li>
                            </ul>
                            <ul>
                                <li><i class="fa fa-caret-right"></i> <a href="#">Cà Mau</a></li>
                                <li><i class="fa fa-caret-right"></i> <a href="#">Vĩnh Long</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="footer-widget">
                            <h4 style="color: blue;">Social</h4>
                            <ul class="social">
                                <li><i class="fa-brands fa-square-facebook"></i><a href="#">Facebook</a></li>
                                <li><i class="fa-brands fa-instagram"></i><a href="#">Instagram</a></li>
                                <li><i class="fa-brands fa-square-twitter"></i><a href="#">Twitter</a></li>
                                <li><i class="fa-brands fa-square-google-plus"></i><a href="#">Google+</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="footer-widget">
                            <h4 style="color: blue;">Contact Us</h4>
                            <ul class="contact-option">
                                <li><i class="fa fa-map-marker"></i> Cần Thơ, Việt Nam</li>
                                <li><i class="fa fa-phone"></i> (+84) 987 654 321</li>
                                <li><i class="fa fa-envelope"></i> dung.tim.pls@gmail.com</li>
                                <li><i class="fa fa-clock-o"></i> Mon - Sat, 08 AM - 06 PM</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> 
            <div class="bd-highlight align-self-center">
            <div class="d-flex bd-highlight">
                <div class="d-flex bd-highlight">
                    <div class="bd-highlight">
                        <div class="flex-grow-1 ms-3" style="color: black;">                        
                        <span>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </span>
                            © Copyrights 2024
                        </div>
                    </div>
                </div>
            </div> <br>
        </div>           
        </div>        
    </footer>
    <img style="width: 150px; height: 200px;" src="../img/noiquy.jpg" alt="Hình ảnh cố định" class="fixed-image-right">
    
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/main.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.min.js"></script>
    <script>
        // Fetch Thành phố
        fetch('../fetch.php?type=city')
            .then(response => response.json())
            .then(data => {
                const cityDropdown = document.getElementById('city');
                data.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.TP_ID;
                    option.textContent = city.TP_TEN;
                    cityDropdown.appendChild(option);
                });
            });

        // Fetch Quận/Huyện khi chọn Thành phố
        document.getElementById('city').addEventListener('change', function () {
            const cityId = this.value;
            const districtDropdown = document.getElementById('district');
            districtDropdown.disabled = !cityId;
            districtDropdown.innerHTML = '<option value="">--Chọn Quận/Huyện--</option>';

            if (cityId) {
                fetch(`../fetch.php?type=district&city_id=${cityId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(district => {
                            const option = document.createElement('option');
                            option.value = district.QH_ID;
                            option.textContent = district.QH_TEN;
                            districtDropdown.appendChild(option);
                        });
                    });
            }
        });

        // Fetch Phường/Xã khi chọn Quận/Huyện
        document.getElementById('district').addEventListener('change', function () {
            const districtId = this.value;
            const wardDropdown = document.getElementById('ward');
            wardDropdown.disabled = !districtId;
            wardDropdown.innerHTML = '<option value="">--Chọn Phường/Xã--</option>';

            if (districtId) {
                fetch(`../fetch.php?type=ward&district_id=${districtId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(ward => {
                            const option = document.createElement('option');
                            option.value = ward.PX_ID;
                            option.textContent = ward.PX_TEN;
                            wardDropdown.appendChild(option);
                        });
                    });
            }
        });

        document.getElementById("searchForm").addEventListener("submit", function (e) {
            const selects = ["city", "district", "ward"];
            selects.forEach(id => {
                const select = document.getElementById(id);
                if (!select.value) {
                    select.value = "0"; // Đặt giá trị mặc định nếu không chọn
                }
            });
        });

    </script>

</body>
</html>
