<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
    <title>Web cho thuê trọ</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/fontawesome.all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/signup.css">
    <link rel="stylesheet" href="../assets/css/index.css">

    <link rel="stylesheet" href="assets/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="assets/css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">    
</head>

<body style="background-color: #faffff;"><br>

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
            echo '<li><a id="logout-btn" href="logout.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng xuất</a></li>';
          } else {
            // Hiển thị button đăng nhập và đăng ký
            echo '<li><a id="../login-btn" href="login.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng nhập</a></li>';
            echo '<li><a id="../signup-btn" href="signup.php" style="color: #000; padding: 1em 1em; border: 1px solid #635454; border-radius: 90px;">Đăng ký</a></li>';
          }
          ?>
      </ul>
    </nav>
    <br> <br>

    <main>
        <div class="container mt-5 p-3 rounded cart" style="background-color: honeydew;">
            <div class="row no-gutters">
                    <div class="product-details mr-2">
                        <a href="../index.php" class="text-decoration-none d-flex flex-row align-items-center"><i
                                class="fa fa-long-arrow-left"></i><span class="mx-3">Quay về trang chủ</span></a>
                        <hr>
                        <h6 class="mb-0">Danh sách mục ưa thích</h6> <br> 
                        

                        <ul class="list-unstyled" style="flex-flow: column wrap; align-content: space-around; flex-wrap: wrap;
                                                      width: 75%; height: 80%;">
            <?php
				$conn = mysqli_connect("localhost", "root", "", "phong_tro");
				$sql = "SELECT * FROM nhatro ORDER BY NT_ID DESC LIMIT 10;";
				$result = mysqli_query($conn, $sql);
            // Duyệt qua từng nhà trọ 
              $idNguoiDung = $_SESSION['TK_ID'];
            while ($row = mysqli_fetch_assoc($result)) {
                $isLiked = false; // Biến kiểm tra nhà trọ đã được yêu thích hay chưa

                // Lấy thông tin yêu thích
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
               
                $sql3 = "SELECT nhatro.* FROM nhatro, yeuthich
                        WHERE nhatro.NT_ID = yeuthich.NT_ID 
                        AND yeuthich.IS_FAV=1 AND yeuthich.TK_ID=$tk_id";
                $result3 = mysqli_query($conn, $sql3);

            while ($row = mysqli_fetch_assoc($result3)) {
                $nt_id = $row['NT_ID'];  
            ?>
                <?php 
                    $imagePath = "../img/phong.jpg";
                    $sqlImage = "SELECT HINH_TEN FROM hinh WHERE HINH_NT = $nt_id LIMIT 1";
                    $resultImage = mysqli_query($conn, $sqlImage);
                    $rowImage = mysqli_fetch_assoc($resultImage);
                    if ($rowImage > 0 ) {
                      $imagePath = "../".$rowImage['HINH_TEN'];
                    } 
                    
                ?>
			<li class="card" style="display: inline-block; width: 47%; left: 15%;">
                <div class="card-header">
                <a href="product.php ?NT_ID=<?php echo $row['NT_ID']; ?>">                
                  <img style="width: 500px; height: 500px;"
                      src=" <?php echo $imagePath; ?>" alt="<?php echo $row['NT_ID']; ?>">
                </a>                
                        <?php
                          // $LT_ID = $row['NT_LOAITRO'];
                          // $sql2 = "SELECT LT_TEN FROM loaitro WHERE LT_ID = $LT_ID";
                          // $result2 = mysqli_query($conn, $sql2);
                          // while ($row2 = mysqli_fetch_assoc($result2)) 
                          // $LT = $row2['LT_TEN'];
                          $CHU_ID = $row['NT_CHU'];
                          $sqlChu = "SELECT * FROM chutro WHERE CT_ID = $CHU_ID";
                          $resultChu = mysqli_query($conn, $sqlChu);
                          while ($rowChu = mysqli_fetch_assoc($resultChu)) 
                          $CT = $rowChu['CT_HO']." ".$rowChu['CT_TEN'];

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
                          $isLiked = true;
                          if ($isLiked == true){ $isFav = 0;
                          ?>
                            <form action="fav_update_logic2.php" method="post">
                              <input type="hidden" name="isFav" value="<?php echo $isFav; ?>">
                              <input type="hidden" name="nt_id" value="<?php echo $nt_id; ?>">
                              <input type="hidden" name="tk_id" value="<?php echo $tk_id; ?>">
                                <button class="btn btn-primary" style="margin: 0 auto; color:#f15a5a;" onclick="like(
                              <?php echo $row['NT_ID']; ?>, this)">
                                  <i class="fas fa-heart <?php echo $isLiked ? 'text-danger' : ''; ?>" ></i> Huỷ ưa thích
                              </button> </form>
                        <?php
                          }?>                        
      </li>
            <?php } ?>
              </ul>
                </div>
            </div>
        </div>
    </main>

    

</body>

</html>