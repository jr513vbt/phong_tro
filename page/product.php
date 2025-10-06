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
  <link rel="stylesheet" href="../assets/css/product.css">

  <link rel="stylesheet" href="../assets/css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/themify-icons.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
    <?php
      include('include2/header.php'); 
    ?>	
<body style="background-color: #faffff;">
        <br> <br> <br> <br>

    <main class="container my-5" style="background-color: #E3F2FD; border-radius: 12px; box-shadow:  0 0 12px #999999;">
        <!-- Phan details product -->
        <section>
            <div class="container">
                <div class="row pt-4 pb-4">
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "phong_tro");
                    $nhatro_id = $_GET['NT_ID'];
                    $sql = "SELECT * FROM nhatro WHERE NT_ID = $nhatro_id;";
                    $result = mysqli_query($conn, $sql);
                // Duyệt qua từng nhà trọ
                while ($row = mysqli_fetch_assoc($result)) {
                    // $isRent = false;
                    $isLiked = false;
                    $nt_id = $row['NT_ID'];

                    if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                    $tk_id = $_SESSION['TK_ID'];
                    $sqlLiked = "SELECT * FROM yeuthich WHERE NT_ID = $nt_id AND TK_ID = $tk_id AND IS_FAV = 1";
                    $resultLiked = mysqli_query($conn, $sqlLiked);
                    $sqlLiked2 = "SELECT * FROM yeuthich WHERE NT_ID = $nt_id AND TK_ID = $tk_id AND IS_FAV = 0";
                    $resultLiked2 = mysqli_query($conn, $sqlLiked2);

                    if (mysqli_num_rows($resultLiked) > 0) {
                        $isLiked = true;   
                }
                    if (mysqli_num_rows($resultLiked2) <= 0) {
                    //$sqlInsert = "INSERT INTO nhatro_yeuthich (NT_ID, TK_ID, IS_FAV) VALUES ($nt_id, $tk_id, 0)";
                    $sqlInsert = "INSERT INTO yeuthich (NT_ID, TK_ID, IS_FAV)
                            SELECT $nt_id, $tk_id, 0
                            WHERE NOT EXISTS (
                                SELECT *
                                FROM yeuthich
                                WHERE NT_ID = $nt_id AND TK_ID = $tk_id ); ";
                    mysqli_query($conn, $sqlInsert);
                } }
                ?> 
                    <div class="col-md-5"> 
                    <div class="anh-chinh">
                        <img class="card-img-top" id="img-card" style="width: 450px; height: 300px;"
                            src="<?php 
                            $tro_id = $row['NT_ID'];
                            $sqlImage = "SELECT HINH_TEN FROM hinh WHERE HINH_NT = $tro_id LIMIT 4";
                            $resultImage = mysqli_query($conn, $sqlImage);
                            // $rowImage = mysqli_fetch_assoc($resultImage);

                            $count = 1;
                            while($rowImage = mysqli_fetch_assoc($resultImage)){
                                foreach($rowImage as $key => $value){
                                    ${"imagePath_".$count} = $value;
                                }
                                $count++;
                            }
                            
                            if ($rowImage > 0){
                                echo"../"; echo $imagePath_1; }
                            else {
                                echo "../img/phong.jpg";
                            }
                                ?>" alt="<?php echo $tro_id; ?>">
                    </div>
                    <div class="anh-luachon">
                        <?php
                            $maxImage = $count;
                            $count = 1;
                            while ($maxImage > 1){
                                ?>  
                                    <img src="<?php echo "../"; echo ${"imagePath_".$count};; ?>" alt="Ảnh sản phẩm" 
                                    data-anh="<?php echo "../"; echo ${"imagePath_".$count};; ?> ">                                    
                                <?php
                                $maxImage--;
                                $count++;
                            }
                        ?>
                        
                    </div> </div>

                    <div class="col-md-7">
                        <?php 
                            // $LT_ID = $row['NT_LOAITRO'];
                            // $sql2 = "SELECT LT_TEN FROM loaitro WHERE LT_ID = $LT_ID";
                            // $result2 = mysqli_query($conn, $sql2);
                            // while ($row2 = mysqli_fetch_assoc($result2)) 
                            // $LT = $row2['LT_TEN'];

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


                            $CHUTRO_ID = $row['NT_CHU'];
                            $sql6 = "SELECT * FROM chutro WHERE CT_ID = $CHUTRO_ID";
                            $result6 = mysqli_query($conn, $sql6);
                            while ($row6 = mysqli_fetch_assoc($result6)) {
                                $CT = $row6['CT_HO']." ".$row6['CT_TEN']; 
                                $ct_sdt = $row6['CT_SDT']; 
                            }
                       
                        ?>   
                    <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fa-solid fa-house"></i> <?php echo $row['NT_TEN']; ?></li>
                        <!-- <li><i class="fa-solid fa-layer-group"></i> <?php //echo "Loại trọ: "; echo $LT; ?></li> -->
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php echo $TP.", ".$QH.", ".$PX.", ".$row['NT_DIACHI']; ?></li>
                        <!-- <li><i class="fa-solid fa-map-marker-alt"></i> <?php //echo $QH; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php //echo $PX; ?></li>
                        <li><i class="fa-solid fa-map-marker-alt"></i> <?php //echo $row['NT_DIACHI']; ?></li> -->
                        <li><i class="fa-solid fa-file-lines"></i> <?php echo $row['NT_MOTA']; ?></li>
                        <!-- <li><i class="fa-solid fa-people-roof"></i> <?php //echo "Số người: "; echo number_format($row['NT_SONGUOI']); ?> người</li> -->
                        <!-- <li><i class="fa-solid fa-ruler-combined"></i> <?php //echo "Diện tích: "; echo $row['NT_DIENTICH']; ?> m²</li> -->
                        <!-- <li><i class="fa-solid fa-money-bill-alt"></i> <?php //echo number_format($row['NT_GIA']); ?> VNĐ</li> -->
                        <li><i class="fa-solid fa-user"></i> <?php echo "Chủ trọ: "; echo $CT; ?></li>
                        <li><i class="fa-regular fa-calendar-days"></i> <?php echo "Ngày đăng: "; echo $row['NT_NGAYDANG']; ?></li>
                        <!-- <li><i class="fa-regular fa-calendar-days"></i> <?php //echo "Ngày cập nhật gần nhất: "; echo $row['NT_NGAYCN']; ?></li> -->
                        <!-- <li><i class="fa-solid fa-calendar-days"></i> <?php //echo "Ngày hết hạn: "; echo $row['NT_NGAYHETHAN']; ?></li> -->
                    </ul>                   
                    </div>
                        <p style="display: flex; justify-content: flex-start;" >
                            <?php //echo"--" .$row['NT_MOTA']; ?> </p>
                        <p>Lorem, ipsum
                            dolor sit amet consectetur adipisicing elit. Odit tenetur corrupti, nulla cupiditate,
                            molestiae, hic distinctio minus laborum atque aliquid ullam. Sapiente accusantium saepe
                            quisquam dolore neque iure velit consectetur?</p>
                            <br>
                    <a href="tel:+84912345678000" class="call-button"><i class="fa-solid fa-phone"></i> Số điện thoại<?php echo ": ".$ct_sdt; ?></a>
                            <br> <br>

                            <?php
                                if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                                if ($isLiked == true){ $isFav = 0;
                          ?>
                            <form action="fav_update_logic2.php" method="post">
                              <input type="hidden" name="isFav" value="<?php echo $isFav; ?>">
                              <input type="hidden" name="nt_id" value="<?php echo $nt_id; ?>">
                              <input type="hidden" name="tk_id" value="<?php echo $tk_id; ?>">
                                <button class="btn btn-primary" style="margin: 0 auto; color:#f15a5a; " onclick="like(
                              <?php echo $row['NT_ID']; ?>, this)">
                                  <i class="fas fa-heart <?php echo $isLiked ? 'text-danger' : ''; ?>" ></i> Huỷ ưa thích
                              </button> </form>
                        <?php
                          } else { $isFav = 1;
                          ?>
                            <form action="fav_update_logic2.php" method="post">
                              <input type="hidden" name="isFav" value="<?php echo $isFav; ?>">
                              <input type="hidden" name="nt_id" value="<?php echo $nt_id; ?>">
                              <input type="hidden" name="tk_id" value="<?php echo $tk_id; ?>">
                              
                                <button class="btn btn-primary" style="margin: 0 auto; color:#e3f2fd;" onclick="like(
                              <?php echo $row['NT_ID']; ?>, this)">
                                  <i class="fa-solid fa-heart <?php echo $isLiked ? 'text-danger2' : ''; ?>" ></i> Thêm vào mục ưa thích
                              </button> </form>
                        <?php }} ?> <br>

            </li>

            <?php
                $nt_id = $row['NT_ID'];
                $sqlLocation = "SELECT * FROM nhatro WHERE NT_ID = $nt_id";
                $resultLocation = mysqli_query($conn, $sqlLocation);
                $rowLocation = mysqli_fetch_assoc($resultLocation);

                // $vd = 0;
                // $kd = 0;
                $vd = $rowLocation['NT_VIDO'];
                $kd = $rowLocation['NT_KINHDO'];
            ?>
            <?php } //end of $row ?>
                    </div>
                </div>
            </div>
        </section>

        <div  class="container my-5" style="background-color: #CCFFFF; border-radius: 12px; box-shadow:  0 0 5px #66FF33; width: 95%;">
            <?php
                include('roomlist.php');
            ?>
        </div>

    

    
        <div  class="container my-5" style="background-color: #CCFFFF; border-radius: 12px; box-shadow:  0 0 5px #66FF33; width: 95%;">            
            <?php
                include('rating.php');
            ?>
            <?php
                $nt_id = $_GET['NT_ID'];
                $sqlCmt = "SELECT * FROM binhluan WHERE BL_NT = $nt_id ORDER BY BL_NGAY DESC LIMIT 3";
                $resultCmt = mysqli_query($conn, $sqlCmt);
                // $rowCmt = mysqli_fetch_assoc($resultCmt);
                while ($rowCmt = mysqli_fetch_assoc($resultCmt)){
                    $USER_ID = $rowCmt['BL_TK'];
                    $sqlUser = "SELECT * FROM taikhoan WHERE TK_ID = $USER_ID";
                    $resultUser = mysqli_query($conn, $sqlUser);
                    while ($rowUser = mysqli_fetch_assoc($resultUser)){
                    $TK = $rowUser['TK_USER']; 
                }
            ?>
            
        <div  class="container my-5" style="background-color: #CCFFCC; border-radius: 12px; box-shadow:  0 0 20px #FFFFFF; width: 90%;">
            <ul class="list-unstyled">
                        <li><i class="fa-solid fa-user"></i> <?php echo $TK; ?></li>
                        <li><i class="fa-solid fa-comment"></i> <?php echo $rowCmt['BL_NOIDUNG']; ?></li>
                        
                        <li><i class="fa-solid fa-star"></i> <?php echo $rowCmt['BL_DANHGIA']; ?></li>                
                        <li><i class="fa-regular fa-calendar-days"></i> <?php echo $rowCmt['BL_NGAY']; ?></li>
                        <!-- <br>  -->
                    </ul>
        </div> 

            <?php
                } //end of $rowCmt
            ?>
            <br>
        </div> 

    <?php
        include('../map.php');
    ?>

    <!-- <h4> Danh sách khoảng cách các địa điểm lân cận </h4> -->
    <?php
        $conn = mysqli_connect("localhost", "root", "", "phong_tro");
        $nt_id = $_GET['NT_ID'];
        $sqlKc = "  SELECT * FROM khoangcach 
                        JOIN nhatro ON khoangcach.KC_NT = nhatro.NT_ID
                        JOIN diadiem ON khoangcach.KC_DD = diadiem.DD_ID
                    WHERE KC_NT = $nt_id ORDER BY KC_KC DESC LIMIT 3    ";
        $resultKc = mysqli_query($conn, $sqlKc);
        // $rowKc = mysqli_fetch_assoc($resultKc);
        while ($rowKc = mysqli_fetch_assoc($resultKc)){
            $kc_nt = $rowKc['NT_TEN'];
            $kc_dd = $rowKc['DD_TEN'];
            $kc_kc = $rowKc['KC_KC'];
    ?>
    <div>
        <ul class="list-unstyled">
                <li><i class="fa-solid fa-signs-post"></i> <?php echo $kc_nt." --> ".$kc_dd.": ".$kc_kc." (km)" ; ?></li>
                        <!-- <br>  -->
                    </ul>
    </div>
    <?php
        } //end of $rowKc
    ?>


    </main>

    <div class="fixed-up-on">
        <a href="#"><img src="../img/up.png" style="width: 50px; height: 50px;" alt=""></a>
      </div>

    <?php
        include('include2/footer.php'); 
    ?>	

    <script>
        // Lấy các ảnh lựa chọn
        const anhLuachon = document.querySelectorAll('.anh-luachon img');
        // Lấy ảnh chính
        const anhChinh = document.querySelector('.anh-chinh img');
        // Thêm sự kiện click cho ảnh lựa chọn
        anhLuachon.forEach(anh => {
            anh.addEventListener('click', function() {
                const anhSrc = this.getAttribute('data-anh');
                anhChinh.src = anhSrc;
            });
        });
    </script>    
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/main.js"></script>
    <style>
        .call-button {
            padding: 15px 30px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .call-button:hover {
            background-color: #45a049;
        }
    </style>

</body>
</html>