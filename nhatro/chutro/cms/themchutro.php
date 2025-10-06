<?php
include 'includes/connect.php';

$query_taikhoan = "SELECT * FROM taikhoan";
$taikhoan_result = $db->query($query_taikhoan);
$taikhoan_data = $taikhoan_result->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    if (empty($_POST['CT_ID'])) {
        // $error[] = 'CT_ID';
        $CT_ID = "null";
    } else {
        $CT_ID = $_POST['CT_ID'];
    }
    if (empty($_POST['TK_USER'])) {
        $error[] = 'TK_USER';
    } else {
        $TK_USER = $_POST['TK_USER'];
    }

    if (empty($_POST['CT_HO'])) {
        $error[] = 'CT_HO';
    } else {
        $CT_HO = $_POST['CT_HO'];
    }
    if (empty($_POST['CT_TEN'])) {
        $error[] = 'CT_TEN';
    } else {
        $CT_TEN = $_POST['CT_TEN'];
    }

    if (empty($_POST['CT_NGAYSINH'])) {
        $error[] = 'CT_NGAYSINH';
    } else {
        $CT_NGAYSINH = $_POST['CT_NGAYSINH'];
    }
    if (empty($_POST['CT_DIACHI'])) {
        $error[] = 'CT_DIACHI';
    } else {
        $CT_DIACHI = $_POST['CT_DIACHI'];
    }
    if (empty($_POST['CT_SDT'])) {
        $error[] = 'CT_SDT';
    } else {
        $CT_SDT = $_POST['CT_SDT'];
    }
    if (empty($_POST['CT_EMAIL'])) {
        $error[] = 'CT_EMAIL';
    } else {
        $CT_EMAIL = $_POST['CT_EMAIL'];
    }
    if (empty($_POST['CT_GIOITINH'])) {
        $error[] = 'CT_GIOITINH';
    } else {
        $CT_GIOITINH = $_POST['CT_GIOITINH'];
    }

    if (empty($error)) {
        // Sử dụng null nếu CT_ID không được cung cấp
        $CT_ID = isset($_POST['CT_ID']) ? $_POST['CT_ID'] : null;

        // Prepare the SQL statement to insert data
        if($CT_ID == "null"){
            $query = "INSERT INTO chutro( TK_USER, CT_HO, CT_TEN, CT_NGAYSINH, CT_DIACHI, CT_SDT, CT_EMAIL, CT_GIOITINH) 
                  VALUES(:TK_USER, :CT_HO, :CT_TEN, :CT_NGAYSINH, :CT_DIACHI, :CT_SDT, :CT_EMAIL, :CT_GIOITINH )";
            
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':TK_USER' => $TK_USER,
                ':CT_HO' => $CT_HO,
                ':CT_TEN' => $CT_TEN,
                ':CT_NGAYSINH' => $CT_NGAYSINH,
                ':CT_DIACHI' => $CT_DIACHI,
                ':CT_SDT' => $CT_SDT,
                ':CT_EMAIL' => $CT_EMAIL,
                ':CT_GIOITINH' => $CT_GIOITINH
            );
            
            $count = $statement->execute($params);
            if ($count) {
                header("location:?page=dsct");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm chủ trọ mới.";
            }
        }
        else {
            $query = "INSERT INTO chutro(CT_ID, TK_USER, CT_HO, CT_TEN, CT_NGAYSINH, CT_DIACHI, CT_SDT, CT_EMAIL, CT_GIOITINH) 
                  VALUES(:CT_ID, :TK_USER, :CT_HO, :CT_TEN, :CT_NGAYSINH, :CT_DIACHI, :CT_SDT, :CT_EMAIL, :CT_GIOITINH )";
                
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':CT_ID' => $CT_ID,
                ':TK_USER' => $TK_USER,
                ':CT_HO' => $CT_HO,
                ':CT_TEN' => $CT_TEN,
                ':CT_NGAYSINH' => $CT_NGAYSINH,
                ':CT_DIACHI' => $CT_DIACHI,
                ':CT_SDT' => $CT_SDT,
                ':CT_EMAIL' => $CT_EMAIL,
                ':CT_GIOITINH' => $CT_GIOITINH
            );
            
            $count = $statement->execute($params);
            if ($count) {
                header("location:?page=dsct");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm chủ trọ mới.";
            }
        }        
        
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Thêm mới chủ trọ</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_ID" class="span6" />
                        <span class="errors">
                            <?php
                            // if (!empty($error) && in_array('CT_ID', $error)) {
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
                                <option value="<?php echo $taikhoan['TK_USER']; ?>"><?php echo $taikhoan['TK_USER']." -- Q=".$taikhoan['QUYEN_ID']; ?></option>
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
                    <label class="control-label">Họ chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_HO" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_HO', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div><div class="control-group">
                    <label class="control-label">Tên chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_TEN" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_TEN', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="date" name="CT_NGAYSINH" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_NGAYSINH', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Địa chỉ</label>
                    <div class="controls">
                        <input type="text" name="CT_DIACHI" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_DIACHI', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">SĐT</label>
                    <div class="controls">
                        <input type="text" name="CT_SDT" class="span6" />
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_SDT', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Email</label>
                    <div class="controls">
                        <input type="text" name="CT_EMAIL" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_EMAIL', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Giới tính</label>
                    <div class="controls">
                        <input type="text" name="CT_GIOITINH" class="span6" />
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('CT_GIOITINH', $error)) {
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
