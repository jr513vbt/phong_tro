<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="./img/logo.jpg">
  <title>Thông tin khách hàng</title>
  <link rel="stylesheet" type="text/css" href="./assets/css/fontawesome.all.min.css">
  <link rel="stylesheet" type="text/css" href="./assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="assets/css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="assets/css/themify-icons.css" type="text/css">

  <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/contract.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
  
<script type="text/javascript" src="./assets/css/bootstrap.min.css.map"></script>
<script type="text/javascript" src="./assets/js/bootstrap.min.js.map"></script>
<script type="text/javascript" src="./assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="./assets/js/jquery-3.6.0.min.js"></script>
</head>

<body>
  
<header>
    <h2 style="color: white;
          text-align: center;
          background-color: #333;
          padding: 1rem 0;  ">Thông tin người dùng</h2>
  </header>
  <main>    
  <?php
      $tk_id = $_GET['TK_ID'];
      $conn = mysqli_connect("localhost", "root", "", "phong_tro");
      // Lấy danh sách nhà trọ từ bảng taikhoan
        $queryTk = "SELECT * FROM taikhoan WHERE TK_ID = $tk_id";
        $tk_result = mysqli_query($conn, $queryTk);
        while ($rowTk = mysqli_fetch_assoc($tk_result)) {
          $TK = $rowTk['TK_USER']; }

      if (isset($_GET['notification'])){
        $notification = $_GET['notification'];
        echo "<script>alert('Cập nhật thành công!!');</script>"
    ?>
    <?php
    }
        if ( $tk_id != NULL) {
            $sqlKh = "SELECT * FROM khachhang WHERE TK_USER = $TK";
            $resultKh = mysqli_query($conn, $sqlKh);
        while ($rowKh = mysqli_fetch_assoc($result)) {
            $kh_id = $rowKh['KH_ID'];
            $kh_ho = $rowKh['KH_HO'];
            $kh_ten = $rowKh['KH_TEN'];
            $kh_ngaysinh = $rowKh['KH_NGAYSINH'];
            $kh_diachi = $rowKh['KH_DIACHI'];
            $kh_sdt = $rowKh['KH_SDT'];
            $kh_email = $rowKh['KH_EMAIL'];
            $kh_gioitinh = $rowKh['KH_GIOITINH'];
        }
    ?>
<div class="product-details mr-2">
        <a href="../index.php" class="text-decoration-none d-flex flex-row align-items-center"><i
          class="fa fa-long-arrow-left"></i><span class="mx-3">Quay về trang chủ</span></a>
    </div> <br> 
<form id="contract-form" action="info_save.php" method="post">
      <div class="container2">
      <div class="form-group">
        <label for="hoten_kh">Họ và Tên:</label>
        <input type="hidden" name="tk_id" value="<?= $tk_id; ?>">
        <input type="hidden" name="kh_id" value="<?= $kh_id; ?>">
        <input type="text" id="hoten_kh" name="hoten_kh" value="<?= $kh_ten ?>" required>
      </div>
      <div class="form-group">
        <label for="diachi_kh">Địa Chỉ:</label>
        <input type="text" id="diachi_kh" name="diachi_kh" value="<?= $kh_diachi ?>" required>
      </div>
      <div class="form-group">
        <label for="sdt_kh">Số điện thoại:</label>
        <input type="text" id="sdt_kh" name="sdt_kh" value="<?= $kh_sdt ?>" required>
      </div>
      <div class="form-group">
        <label for="ngaysinh_kh">Ngày sinh:</label>
        <input type="text" id="ngaysinh_kh" name="ngaysinh_kh" value="<?= $kh_ngaysinh ?>" required>
      </div>  </div>  <br> 

      <div class="form-group" style="text-align: center;">
        <button type="submit">Cập nhật</button>
      </div>     
      
</form>
    <?php  
        }
    ?>
</main>
    <script>
      function displayNotification(notification) {
            var notification = "<?php $notification = $_GET['notification']; echo $notification; ?>"; 
            alert(notification); 
        }
    </script>
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/main.js"></script>
    <script type="text/javascript" src="./assets/js/bootstrap.min.js"></script>
    
</body>