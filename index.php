<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="./img/logo.jpg">
  <title>Website cho thuê trọ</title>
  <link rel="stylesheet" type="text/css" href="./assets/css/fontawesome.all.min.css">
  <link rel="stylesheet" type="text/css" href="./assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/index.css">

  <link rel="stylesheet" href="assets/css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="assets/css/themify-icons.css" type="text/css">
  <link rel="stylesheet" href="assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body style="background-color: #faffff">
  <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: #e3f2fd">

    <?php
      include('include/header_index.php'); 
    ?>	
  </nav> 
  <br> <br> <br> <br> <br>
    <?php
      include('include/slide_image.php'); 
    ?>
    <?php
      include 'fetch_functions.php';
    ?>
    <?php
      include('include/search_bar.php');
    ?>
  
	
	<main class="container my-4" >
	<section id="top-sale" class="mt-4">
        <h4 id="topsale_header" class="font-rubik font-size-20 d-flex justify-content-center mt-5">
          Tìm nhanh
        </h4>
		<div class="row">
          <div class="col-md-4 col-sm-12 d-flex justify-content-center mt-2" style="background-color: #e8dfdf;">
            <div class="card" style="background-color: #E3F2FD;">
              <img  style="width: 200px; height: 150px;"
                class="card-img-top"
                src="img/CanTho_BenNK.png"
                alt="Phòng trọ Cần Thơ"
                onclick=""/>
              <div class="card-body">
                <h5> Phòng trọ Cần Thơ </h5> 
                <form action="page/search.php" method="post">
                  <input type="hidden" name="tinh_thanh" value="1">
                  <input type="hidden" name="gia" value="0">
                  <input type="hidden" name="dien_tich" value="0">
                  <input type="hidden" name="tt_p" value="0">
                  <button type="submit" class="btn btn-primary" style="margin: 0 auto;">Tìm kiếm</button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-sm-12 d-flex justify-content-center mt-2" style="background-color: #e8dfdf;">
            <div class="card" style="background-color: #E3F2FD;">
              <img  style="width: 200px; height: 150px;"
                class="card-img-top"
                src="img/HCM_QT.png"
                alt="Phòng trọ Hồ Chí Minh"
                onclick=""/>
              <div class="card-body">
                <h5> Phòng trọ Hồ Chí Minh </h5>
                <form action="page/search.php" method="post">
                  <input type="hidden" name="tinh_thanh" value="2">
                  <input type="hidden" name="gia" value="0">
                  <input type="hidden" name="dien_tich" value="0">
                  <input type="hidden" name="tt_p" value="0">
                  <button type="submit" class="btn btn-primary" style="margin: 0 auto;">Tìm kiếm</button>
                </form>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-sm-12 d-flex justify-content-center mt-2" style="background-color: #e8dfdf;">
            <div class="card" style="background-color: #E3F2FD;">
              <img  style="width: 200px; height: 150px;"
                class="card-img-top"
                src="img/LamDong_HXH.jpg"
                alt="Phòng trọ Lâm Đồng"
                onclick=""/>
              <div class="card-body">
                <h5> Phòng trọ Lâm Đồng </h5>
                <form action="page/search.php" method="post">
                  <input type="hidden" name="tinh_thanh" value="3">
                  <input type="hidden" name="gia" value="0">
                  <input type="hidden" name="dien_tich" value="0">
                  <input type="hidden" name="tt_p" value="0">
                  <button type="submit" class="btn btn-primary" style="margin: 0 auto;">Tìm kiếm</button>
                </form>
              </div>
            </div>
          </div>
		</div>
    </section>
	<hr/>
    </main>
  
  <div class="container">
    <div class="container my-5">
          <div class="container">
          <h4 id="topsale_header" class="font-rubik font-size-20 d-flex justify-content-center mt-5">
            Danh sách nhà trọ
          </h4>
          <?php
          // $conn = mysqli_connect("host", "root", "", "phong_tro");
          $resultCount = mysqli_query($conn, "SELECT COUNT(NT_ID) AS count FROM nhatro;");
          while ($rowCount = mysqli_fetch_assoc($resultCount)) 
              $count = $rowCount['count'];
              $max = $count/9;
              $maxPage = ceil($max);
            
              $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
              $page = max(1, min($page, $maxPage));
              $prevPage = ($page > 1) ? $page - 1 : 1;
              $nextPage = ($page < $maxPage) ? $page + 1 : $maxPage;
          ?>          
</div>
        <ul class="list-unstyled" style="display: flex; flex-wrap: wrap;">
      <?php
        $from = $page * 9 - 9;
        // $sqlList = "SELECT * FROM nhatro ORDER BY NT_ID DESC LIMIT $from, 9;";
        $sqlList = "SELECT * FROM nhatro ORDER BY NT_ID ASC LIMIT $from, 9;";

				$result = mysqli_query($conn, $sqlList); 
        $isRent = false;
            // Duyệt qua từng nhà trọ 
            while ($row = mysqli_fetch_assoc($result)) {
                $isLiked = false; // Biến kiểm tra nhà trọ đã được yêu thích hay chưa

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
			<li class="card" style="display: inline-block; width: 31%; background-color: #E3F2FD;">
                <div class="card-header" >
                <a href="page/product.php ?NT_ID=<?php echo $row['NT_ID']; ?>"> 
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
                        echo $img;
                           ?>" alt="<?php echo $row['NT_ID'];
                        
                         ?>">
                </a> 
                        <?php
                          // $LT_ID = $row['NT_LOAITRO'];
                          // $sql2 = "SELECT LT_TEN FROM loaitro WHERE LT_ID = $LT_ID";
                          // $result2 = mysqli_query($conn, $sql2);
                          // while ($row2 = mysqli_fetch_assoc($result2)) 
                          // $LT = $row2['LT_TEN'];
                        ?>    
                        <?php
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
                    <ul class="list-unstyled" >
                        <li><i class="fa-solid fa-house"></i> <?php echo $row['NT_TEN']; ?></li>
                        <!-- <li><i class="fa-solid fa-layer-group"></i> <?php //echo $LT; ?></li> -->
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $TP; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $QH; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $PX; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $row['NT_DIACHI']; ?></li>
                        <!-- <li><i class="fa-solid fa-people-roof"></i> <?php //echo number_format($row['NT_SONGUOI']); ?> người</li> -->
                        <!-- <li><i class="fa-solid fa-ruler-combined"></i> <?php //echo $row['NT_DIENTICH']; ?> m²</li> -->
                        <!-- <li><i class="fa-solid fa-money-bill-alt"></i> <?php //echo number_format($row['NT_GIA']); ?> VNĐ</li> -->
                        <li><i class="fa-solid fa-user"></i> <?php echo $CT; ?></li>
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
                            <form action="page/fav_update_logic.php" method="post">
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
                            <form action="page/fav_update_logic.php" method="post">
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
    <div class="pagination-container" style="left: 30%;">
        <?php
        if($maxPage >= 2){
      ?>
            <ul>
              <li style="display: inline-block;"><a href="?page=<?php echo $prevPage; ?>">Previous</a></li>

                  <?php
                    $i = $maxPage;
                    $count = 1;
                    while($i >= 1){
                      ?>
                        <li style="display: inline-block;"><a href="?page=<?php echo $count; ?> "> <?php echo $count; ?></a></li>
                      <?php
                      $i--;
                      $count++;
                    }
                  ?>
          
              <li style="display: inline-block;"><a href="?page=<?php echo $nextPage; ?>">Next</a></li>
            </ul>
        <?php
        }
      ?>
    </div> <br> <br>

    <?php
      include('include/footer_index.php'); 
    ?>	
    <?php
      include('include/bonus.php'); 
    ?>	

    <script>
      function changeColor(dropdown) {
        var selectedOption = dropdown.options[dropdown.selectedIndex];
        var hdId = selectedOption.getAttribute('data-hdid');
        window.location.href = 'page/process.php?hdId=' + hdId;
      }
    </script>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/main.js"></script>
    <script type="text/javascript" src="./assets/js/bootstrap.min.js"></script>
    
    <script>
        // Fetch Thành phố
        fetch('fetch.php?type=city')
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
                fetch(`fetch.php?type=district&city_id=${cityId}`)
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
                fetch(`fetch.php?type=ward&district_id=${districtId}`)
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
