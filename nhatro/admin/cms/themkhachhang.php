<?php
include 'includes/connect.php';

$query_taikhoan = "SELECT * FROM taikhoan";
$taikhoan_result = $db->query($query_taikhoan);
$taikhoan_data = $taikhoan_result->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    if (empty($_POST['KH_ID'])) {
        // $error[] = 'KH_ID';
        $KH_ID = "null";
    } else {
        $KH_ID = $_POST['KH_ID'];
    }
    if (empty($_POST['TK_USER'])) {
        $error[] = 'TK_USER';
    } else {
        $TK_USER = $_POST['TK_USER'];
    }

    if (empty($_POST['KH_HO'])) {
        $error[] = 'KH_HO';
    } else {
        $KH_HO = $_POST['KH_HO'];
    }
    if (empty($_POST['KH_TEN'])) {
        $error[] = 'KH_TEN';
    } else {
        $KH_TEN = $_POST['KH_TEN'];
    }

    if (empty($_POST['KH_NGAYSINH'])) {
        $error[] = 'KH_NGAYSINH';
    } else {
        $KH_NGAYSINH = $_POST['KH_NGAYSINH'];
    }
    if (empty($_POST['KH_DIACHI'])) {
        $error[] = 'KH_DIACHI';
    } else {
        $KH_DIACHI = $_POST['KH_DIACHI'];
    }
    if (empty($_POST['KH_SDT'])) {
        $error[] = 'KH_SDT';
    } else {
        $KH_SDT = $_POST['KH_SDT'];
    }
    if (empty($_POST['KH_EMAIL'])) {
        $error[] = 'KH_EMAIL';
    } else {
        $KH_EMAIL = $_POST['KH_EMAIL'];
    }
    if (empty($_POST['KH_GIOITINH'])) {
        $error[] = 'KH_GIOITINH';
    } else {
        $KH_GIOITINH = $_POST['KH_GIOITINH'];
    }

    if (empty($error)) {
        // Sử dụng null nếu KH_ID không được cung cấp
        $KH_ID = isset($_POST['KH_ID']) ? $_POST['KH_ID'] : null;

        // Prepare the SQL statement to insert data
        if($KH_ID == "null"){
            $query = "INSERT INTO khachhang( TK_USER, KH_HO, KH_TEN, KH_NGAYSINH, KH_DIACHI, KH_SDT, KH_EMAIL, KH_GIOITINH) 
                  VALUES(:TK_USER, :KH_HO, :KH_TEN, :KH_NGAYSINH, :KH_DIACHI, :KH_SDT, :KH_EMAIL, :KH_GIOITINH )";
            
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':TK_USER' => $TK_USER,
                ':KH_HO' => $KH_HO,
                ':KH_TEN' => $KH_TEN,
                ':KH_NGAYSINH' => $KH_NGAYSINH,
                ':KH_DIACHI' => $KH_DIACHI,
                ':KH_SDT' => $KH_SDT,
                ':KH_EMAIL' => $KH_EMAIL,
                ':KH_GIOITINH' => $KH_GIOITINH
            );
            
            $count = $statement->execute($params);
            if ($count) {
                header("location:?page=dskh");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm khách hàng mới.";
            }
        }
        else {
            $query = "INSERT INTO khachhang(KH_ID, TK_USER, KH_HO, KH_TEN, KH_NGAYSINH, KH_DIACHI, KH_SDT, KH_EMAIL, KH_GIOITINH) 
                  VALUES(:KH_ID, :TK_USER, :KH_HO, :KH_TEN, :KH_NGAYSINH, :KH_DIACHI, :KH_SDT, :KH_EMAIL, :KH_GIOITINH )";
                
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':KH_ID' => $KH_ID,
                ':TK_USER' => $TK_USER,
                ':KH_HO' => $KH_HO,
                ':KH_TEN' => $KH_TEN,
                ':KH_NGAYSINH' => $KH_NGAYSINH,
                ':KH_DIACHI' => $KH_DIACHI,
                ':KH_SDT' => $KH_SDT,
                ':KH_EMAIL' => $KH_EMAIL,
                ':KH_GIOITINH' => $KH_GIOITINH
            );
            
            $count = $statement->execute($params);
            if ($count) {
                header("location:?page=dskh");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm khách hàng mới.";
            }
        }        
        
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Thêm mới Khách Hàng</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã Khách Hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_ID" class="span6" />
                        <span class="errors">
                            <?php
                            // if (!empty($error) && in_array('KH_ID', $error)) {
                            //     echo "Mời nhập thông tin!";
                            // }
                            ?>
                        </span>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Tài Khoản</label>
                    <div class="controls">
                        <select name="TK_USER" class="span6">
                            <?php foreach ($taikhoan_data as $taikhoan) : ?>
                                <option value="<?php echo $taikhoan['TK_USER']; ?>"><?php echo $taikhoan['TK_USER']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('TK_USER', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Họ Khách Hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_HO" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_HO', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div><div class="control-group">
                    <label class="control-label">Tên Khách Hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_TEN" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_TEN', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="date" name="KH_NGAYSINH" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_NGAYSINH', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Địa chỉ</label>
                    <div class="controls">
                        <input type="text" name="KH_DIACHI" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_DIACHI', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">SĐT</label>
                    <div class="controls">
                        <input type="text" name="KH_SDT" class="span6" />
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_SDT', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Email</label>
                    <div class="controls">
                        <input type="text" name="KH_EMAIL" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_EMAIL', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Giới tính</label>
                    <div class="controls">
                        <input type="text" name="KH_GIOITINH" class="span6" />
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KH_GIOITINH', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn-inverse">Thêm mới</button>      
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
