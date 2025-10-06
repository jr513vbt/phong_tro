<?php    
        $nt_id = $_GET['NT_ID'];
        $sqlRoom = "SELECT * FROM phong WHERE P_NT = $nt_id";
        $resultRoom = mysqli_query($conn, $sqlRoom);
        $rowRoom = mysqli_fetch_assoc($resultRoom);
    ?>

    
<section class="property-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="property-sidebar">
                    <h4 style="text-align: center;">THÔNG TIN</h4>
                    <div class="sidebar-search">

                    </div>

                    <div class="best-agents">
                        
                    </div>
                </div>

            </div>
            <div class="col-lg-9">
                <h4 class="property-title">DANH SÁCH PHÒNG</h4>
                <div class="property-list">


                    <?php
                        // SELECT DISTINCT *
                        
                         $query = "SELECT *
                         FROM phong
                            JOIN loaiphong ON phong.P_LOAIPHONG = loaiphong.LP_ID
                            JOIN kieuphong ON phong.P_KIEUPHONG = kieuphong.KP_ID
                            JOIN trangthai ON phong.P_TT = trangthai.TT_ID
                            JOIN giaphong ON phong.P_ID = giaphong.GP_P
                            JOIN nhatro ON phong.P_NT = nhatro.NT_ID
                            JOIN hinh ON phong.P_ID = hinh.HINH_PHONG
                         WHERE nhatro.NT_ID = '$_GET[NT_ID]'
                         ORDER BY phong.P_ID ASC
                         ";
                    
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $p_id = $row['P_ID'];
                            $p_nt = $row['P_NT'];
                            $p_ten = $row['P_TEN'];

                            $lp_ten = $row['P_LOAIPHONG'];
                            $diachi = $row['NT_DIACHI'];

                            $songuoi = $row['KP_SONGUOI'];
                            $giathue = $row['GP_GIA'];
                            $tt_ten = $row['TT_TEN'];
                            $format_giathue = number_format($giathue, 0, ',', '.');
                            $dientich = $row['LP_DIENTICH'];
                            $format_dientich = floor($dientich);

                            // $p_image = "../img/phong.jpg";
                            $p_image = "../".$row['HINH_TEN'];
                            ?>


                                <div class="single-property-item">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="property-pic">
                                                <img style="width: 200px; height: 220px;" src="<?php echo $p_image; ?>" alt="Property Image">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="property-text">
                                                <!-- <div class="s-text">For Rent</div> -->
                                                <h5 class="r-title"><?php echo "PHÒNG $p_ten"; ?></h5>
                                                <div class="properties-location"><i class="icon_pin"></i>
                                                    <?php echo $diachi; ?>
                                                </div>
                                                <div class="properties-location">
                                                    <?php 
                                                    if ($row['TT_ID']==1) {
                                                        if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {                                                            
                                                            echo "Đã có người đặt ";
                                                            echo "<br>";
                                                            echo "<a href='datphong.php?P_ID=$p_id' class='btn' style='background-color: #EEC900;'>ĐẶT PHÒNG</a>";
                                                        } else echo "Đã có người đặt";
                                                    }
                                                    if ($row['TT_ID']==2) {
                                                        if (isset($_SESSION['TK_ID']) && $_SESSION['TK_ID'] !== 0) {
                                                            echo "Chưa có người đặt ";
                                                            echo "<br>";
                                                            echo "<a href='datphong.php?P_ID=$p_id' class='btn' style='background-color: #00FF00;'>ĐẶT PHÒNG</a>";
                                                        } else echo "Chưa có người đặt";
                                                    }
                                                    if ($row['TT_ID']==3) {
                                                        echo "Đã có người ở";
                                                    }
                                                    ?>
                                                    
                                                    
                                                </div>
                                                <p><?php echo "$format_giathue VNĐ/tháng"; ?></p>
                                                <ol class="room-features">
                                                    <li>
                                                        <i class="fa-solid fa-bed"></i>                                            
                                                        <p>Só người tối đa: <?php echo " $songuoi "; ?></p>
                                                        
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-question"></i>
                                                        <p>Tình trạng: <?php echo " $tt_ten "; ?>&nbsp;&nbsp;</p>
                                                        
                                                    </li>
                                                    <li>
                                                        <i class="fa-solid fa-ruler-combined"></i>
                                                        <p>Diện tích: <?php echo "$format_dientich m²"; ?></p>
                                                        
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <!-- </a> -->

                            <?php
                        }
                    } else {
                        // Nếu không có dữ liệu trả về từ truy vấn
                        echo "Không tìm thấy nhà trọ nào";
                    }
                    ?>


                </div>
                <div class="property-pagination">
                    <a href="#">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                </div>
            </div>
        </div>
    </div>
</section>
