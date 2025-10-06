<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
  <title>Thông tin khách hàng</title>
  <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/index.css">
  <link rel="stylesheet" href="../assets/css/style.css" type="text/css">
  <link rel="stylesheet" href="../assets/css/rating.css">
</head>
<br> <br>
<body>

<?php
  // $is_cmt = true;
  // $is_cmt = false;

  
  if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
    $is_cmt = true;
  }
  else {
    $is_cmt = false;
  }
?>

    <?php
      if(!$is_cmt){
    ?>
      <form id="comment-rating" action="#" method="post">
    <?php
      } else{
    ?>
      <form id="comment-rating" action="cmt_save.php" method="post">
    <?php
      }
    ?>

<div class="container2" style="width:95%;"> 
  <div class="form-group"><br>
    <div class="rating"><br><br>

      <input value="5" name="rate" id="star5" type="radio">
      <label title="text" for="star5"></label>

      <input value="4" name="rate" id="star4" type="radio" checked="">
      <label title="text" for="star4"></label>

      <input value="3" name="rate" id="star3" type="radio">
      <label title="text" for="star3"></label>
      
      <input value="2" name="rate" id="star2" type="radio">
      <label title="text" for="star2"></label>
      
      <input value="1" name="rate" id="star1" type="radio">
      <label title="text" for="star1"></label>
    </div>
  </div> 
  <span style="width:70px;"><br><br><br></span>
<?php
  $day = date("Y-m-d");
?>
  <input type="hidden" name="nt_id" value="<?php echo $_GET['NT_ID']; ?>" >
  <?php  
    if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0){
  ?>
  <input type="hidden" name="tk_id" value="<?php echo $_SESSION['TK_ID']; ?>" >
  <?php 
    }
  ?>
  <input type="hidden" name="day" value="<?php echo $day; ?>">

    <div style="justify-content: space-between;"><br>
      <textarea type="text" id="content" name="content" placeholder="Nội dung bình luận" style="width: 450px;"></textarea> <br><br>


      <?php
        if(!$is_cmt){
      ?>
        <button class="btn2">
          <span>Not allowed!</span>
          <span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-miterlimit="2" stroke-linejoin="round" fill-rule="evenodd" clip-rule="evenodd">
              <path fill-rule="nonzero" d="m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 1.5c-4.69 0-8.497 3.807-8.497 8.497s3.807 8.498 8.497 8.498 8.498-3.808 8.498-8.498-3.808-8.497-8.498-8.497zm0 7.425 2.717-2.718c.146-.146.339-.219.531-.219.404 0 .75.325.75.75 0 .193-.073.384-.219.531l-2.717 2.717 2.727 2.728c.147.147.22.339.22.531 0 .427-.349.75-.75.75-.192 0-.384-.073-.53-.219l-2.729-2.728-2.728 2.728c-.146.146-.338.219-.53.219-.401 0-.751-.323-.751-.75 0-.192.073-.384.22-.531l2.728-2.728-2.722-2.722c-.146-.147-.219-.338-.219-.531 0-.425.346-.749.75-.749.192 0 .385.073.531.219z"></path>
            </svg>
          </span>
        </button><br>
      <?php
        } else{
      ?>
        <button class="button" type="submit" style="margin-bottom: 10%;">
          <div class="svg-wrapper-1">
            <div class="svg-wrapper">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                <path fill="none" d="M0 0h24v24H0z"></path>
                <path fill="currentColor" d="M1.946 9.315c-.522-.174-.527-.455.01-.634l19.087-6.362c.529-.176.832.12.684.638l-5.454 19.086c-.15.529-.455.547-.679.045L12 14l6-8-8 6-8.054-2.685z"></path>
              </svg>
            </div>
          </div>
          <span>Send</span>
        </button>
      <?php
        }
      ?>
      
        
    </div>
    </div>
    </form>
    
    
</body>
</html>