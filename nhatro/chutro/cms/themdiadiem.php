<?php
include 'includes/connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    if (empty($_POST['DD_ID'])) {
        // $error[] = 'DD_ID';
        $DD_ID = "null";
    } else {
        $DD_ID = $_POST['DD_ID'];
    }
    if (empty($_POST['DD_TEN'])) {
        $error[] = 'DD_TEN';
    } else {
        $DD_TEN = $_POST['DD_TEN'];
    }

    if (empty($_POST['DD_LOAI'])) {
        $error[] = 'DD_LOAI';
    } else {
        $DD_LOAI = $_POST['DD_LOAI'];
    }
    if (empty($_POST['DD_VIDO'])) {
        $error[] = 'DD_VIDO';
    } else {
        $DD_VIDO = $_POST['DD_VIDO'];
    }

    if (empty($_POST['DD_KINHDO'])) {
        $error[] = 'DD_KINHDO';
    } else {
        $DD_KINHDO = $_POST['DD_KINHDO'];
    }
    if (empty($_POST['DD_ANH'])) {
        // $error[] = 'DD_ANH';
        $DD_ANH = "";
    } else {
        $DD_ANH = $_POST['DD_ANH'];
    }

    if (empty($error)) {
        // Sử dụng null nếu DD_ID không được cung cấp
        $DD_ID = isset($_POST['DD_ID']) ? $_POST['DD_ID'] : null;

        // Prepare the SQL statement to insert data
        if($DD_ID == "null"){
            $db->exec('SET FOREIGN_KEY_CHECKS=0');
            $query = "INSERT INTO diadiem( DD_TEN, DD_LOAI, DD_VIDO, DD_KINHDO, DD_ANH) 
                  VALUES(:DD_TEN, :DD_LOAI, :DD_VIDO, :DD_KINHDO, :DD_ANH )";
            
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':DD_TEN' => $DD_TEN,
                ':DD_LOAI' => $DD_LOAI,
                ':DD_VIDO' => $DD_VIDO,
                ':DD_KINHDO' => $DD_KINHDO,
                ':DD_ANH' => $DD_ANH
            );
            
            $count = $statement->execute($params);
            $db->exec('SET FOREIGN_KEY_CHECKS=1');
            if ($count) {
                header("location:?page=qldd");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm mới.";
            }
        }
        else {
            $db->exec('SET FOREIGN_KEY_CHECKS=0');
            $query = "INSERT INTO diadiem(DD_ID, DD_TEN, DD_LOAI, DD_VIDO, DD_KINHDO, DD_ANH) 
                  VALUES(:DD_ID, :DD_TEN, :DD_LOAI, :DD_VIDO, :DD_KINHDO, :DD_ANH )";
                
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':DD_ID' => $DD_ID,
                ':DD_TEN' => $DD_TEN,
                ':DD_LOAI' => $DD_LOAI,
                ':DD_VIDO' => $DD_VIDO,
                ':DD_KINHDO' => $DD_KINHDO,
                ':DD_ANH' => $DD_ANH
            );
            
            $count = $statement->execute($params);
            $db->exec('SET FOREIGN_KEY_CHECKS=1');
            if ($count) {
                header("location:?page=qldd");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm mới.";
            }
        }        
        
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Thêm mới địa điểm</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã địa điểm</label>
                    <div class="controls">
                        <input type="text" name="DD_ID" class="span6" />
                        <span class="errors">
                            <?php
                            // if (!empty($error) && in_array('DD_ID', $error)) {
                            //     echo "Mời nhập thông tin!";
                            // }
                            ?>
                        </span>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Địa điểm tên</label>
                    <div class="controls">
                    <input type="text" name="DD_TEN" class="span6"/>                       
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('DD_TEN', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Loại địa điểm</label>
                    <div class="controls">
                        <select name="DD_LOAI" class="span6">
                            <option value="school">Trường học</option>
                            <option value="hospital" selected>Bệnh viện</option>
                            <option value="market">Cửa hàng</option>
                        </select>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('DD_LOAI', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div><div class="control-group">
                    <label class="control-label">Vĩ độ</label>
                    <div class="controls">
                        <input type="text" name="DD_VIDO" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('DD_VIDO', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Kinh độ</label>
                    <div class="controls">
                        <input type="text" name="DD_KINHDO" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('DD_KINHDO', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Hình ảnh</label>
                    <div class="controls">
                        <input type="text" name="DD_ANH" class="span6"/>
                        <span class="errors">
                            <?php
                            // if (!empty($error) && in_array('DD_ANH', $error)) {
                            //     echo "Mời nhập thông tin!";
                            // }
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
