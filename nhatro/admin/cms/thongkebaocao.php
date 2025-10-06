
<?php
$year = isset($_GET['year']) ? $_GET['year'] : 0;
$month = isset($_GET['month']) ? $_GET['month'] : 0;

// Kết nối database
$mysqli = new mysqli("localhost", "root", "", "phong_tro");
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}


$sqlTk = $mysqli->prepare("
    SELECT taikhoan.QUYEN_ID, quyen.QUYEN_TEN, COUNT(*) AS SoLuong,
                                (SELECT COUNT(*) 
                                FROM taikhoan 
                                WHERE (YEAR(taikhoan.TK_NGAYTAO) = ? OR ? = 0) 
                                    AND (MONTH(taikhoan.TK_NGAYTAO) = ? OR ? = 0)) AS TongSoTaiKhoan
    FROM taikhoan
        JOIN quyen ON taikhoan.QUYEN_ID = quyen.QUYEN_ID
    WHERE (YEAR(taikhoan.TK_NGAYTAO) = ? OR ? = 0) AND (MONTH(taikhoan.TK_NGAYTAO) = ? OR ? = 0)
    GROUP BY taikhoan.QUYEN_ID
");
$sqlTk->bind_param("iiiiiiii", $year, $year, $month, $month, $year, $year, $month, $month);
$sqlTk->execute();
$resultTk = $sqlTk->get_result();


$sqlNt = $mysqli->prepare("
    SELECT nhatro.NT_TP, tinh_tp.TP_TEN, nhatro.NT_QH, quanhuyen.QH_TEN, nhatro.NT_PX, phuong_xa.PX_TEN, COUNT(*) AS SoLuong,
                                (SELECT COUNT(*) 
                                FROM nhatro 
                                WHERE (YEAR(nhatro.NT_NGAYDANG) = ? OR ? = 0) 
                                    AND (MONTH(nhatro.NT_NGAYDANG) = ? OR ? = 0)) AS TongSoNhaTro
    FROM nhatro
        JOIN tinh_tp ON nhatro.NT_TP = tinh_tp.TP_ID
        JOIN quanhuyen ON nhatro.NT_QH = quanhuyen.QH_ID
        JOIN phuong_xa ON nhatro.NT_PX = phuong_xa.PX_ID
    WHERE (YEAR(nhatro.NT_NGAYDANG) = ? OR ? = 0) AND (MONTH(nhatro.NT_NGAYDANG) = ? OR ? = 0)
    GROUP BY nhatro.NT_TP, nhatro.NT_QH, nhatro.NT_PX
");
$sqlNt->bind_param("iiiiiiii", $year, $year, $month, $month, $year, $year, $month, $month);
$sqlNt->execute();
$resultNt = $sqlNt->get_result();


$sqlLogs = $mysqli->prepare("
    SELECT logs.TK_ID, taikhoan.TK_USER, logs.LOGS_ACTION, COUNT(*) AS SoLuong,
                                (SELECT COUNT(*) 
                                FROM logs 
                                WHERE (YEAR(logs.LOGS_TIME) = ? OR ? = 0) 
                                    AND (MONTH(logs.LOGS_TIME) = ? OR ? = 0)) AS TongSoLogs
    FROM logs
        JOIN taikhoan ON logs.TK_ID = taikhoan.TK_ID
    WHERE (YEAR(LOGS_TIME) = ? OR ? = 0) AND (MONTH(LOGS_TIME) = ? OR ? = 0)
    GROUP BY LOGS_ACTION
");
$sqlLogs->bind_param("iiiiiiii", $year, $year, $month, $month, $year, $year, $month, $month);
$sqlLogs->execute();
$resultLogs = $sqlLogs->get_result();
?>

<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa tài khoản này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoatkbc&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Trang thống kê</h3>
                      </div>
                      
                        <form method="GET" action="">
                            <input type="hidden" name="page" value="tkbc">
                            <label for="year">Năm:</label>
                            <select name="year" id="year">
                                <option value="0">Tất cả</option>
                                <?php
                                $currentYear = date('Y');
                                for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <label for="month">Tháng:</label>
                            <select name="month" id="month">
                                <option value="0">Tất cả</option>
                                <?php
                                for ($i = 1; $i <= 12; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select> <br>
                            <button type="submit">Lọc</button>
                        </form>

                            <div class="module-body table">                            
                                    <h4>Thống kê tài khoản được tạo</h4>
                                    <table border="1px" class="datatable-1 table display">
                                    <thead>
                                        <tr>
                                            <th>Quyền id</th>
                                            <th>Quyền tên</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số tài khoản</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $resultTk->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo $row['QUYEN_ID']; ?></td>
                                            <td><?php echo $row['QUYEN_TEN']; ?></td>
                                            <td><?php echo $row['SoLuong']; ?></td>
                                            <td><?php echo $row['TongSoTaiKhoan']; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Quyền id</th>
                                            <th>Quyền tên</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số tài khoản</th>
                                        </tr>
                                    </tfoot>
                                    </table>

                                    <h4>Thống kê nhà trọ được đăng</h4>
                                    <table border="1px" class="datatable-1 table display">
                                    <thead>
                                        <tr>
                                            <th>Thành phố id</th>
                                            <th>Thành phố tên</th>
                                            <th>Quận huyện id</th>
                                            <th>Quận huyện tên</th>
                                            <th>Phường xã id</th>
                                            <th>Phường xã tên</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số nhà trọ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $resultNt->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo $row['NT_TP']; ?></td>
                                            <td><?php echo $row['TP_TEN']; ?></td>
                                            <td><?php echo $row['NT_QH']; ?></td>
                                            <td><?php echo $row['QH_TEN']; ?></td>
                                            <td><?php echo $row['NT_PX']; ?></td>
                                            <td><?php echo $row['PX_TEN']; ?></td>
                                            <td><?php echo $row['SoLuong']; ?></td>
                                            <td><?php echo $row['TongSoNhaTro']; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Thành phố id</th>
                                            <th>Thành phố tên</th>
                                            <th>Quận huyện id</th>
                                            <th>Quận huyện tên</th>
                                            <th>Phường xã id</th>
                                            <th>Phường xã tên</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số nhà trọ</th>
                                        </tr>
                                    </tfoot>
                                    </table>

                                    <h4>Thống kê hành động được thực thi</h4>
                                    <table border="1px" class="datatable-1 table display">
                                    <thead>
                                        <tr>
                                            <th>Tài khoản thực thi</th>
                                            <th>Tài khoản tên</th>
                                            <th>Hành động</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số lượng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $resultLogs->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo $row['TK_ID']; ?></td>
                                            <td><?php echo $row['TK_USER']; ?></td>
                                            <td><?php echo $row['LOGS_ACTION']; ?></td>
                                            <td><?php echo $row['SoLuong']; ?></td>
                                            <td><?php echo $row['TongSoLogs']; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                            <th>Tài khoản thực thi</th>
                                            <th>Tài khoản tên</th>
                                            <th>Hành động</th>
                                            <th>Số lượng</th>
                                            <th>Tổng số lượng</th>
                                        </tr>
                                    </tfoot>
                                    </table>

                                    <a href='index.php?page=themtkbc'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                            </div>

            </div> 
         </div>
     </div>

  