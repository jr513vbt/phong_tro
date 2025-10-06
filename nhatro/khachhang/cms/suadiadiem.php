<?php
include 'includes/connect.php';

// Biến để lưu thông tin chủ trọ cần sửa
$edit_diadiem = null;

// Kiểm tra xem có yêu cầu sửa không và lấy thông tin của chủ trọ cần sửa
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $edit_diadiem_id = $_GET['id'];
    $query_edit_diadiem = "SELECT * FROM diadiem WHERE DD_ID = :DD_ID";
    $statement_edit_diadiem = $db->prepare($query_edit_diadiem);
    $statement_edit_diadiem->execute(array(':DD_ID' => $edit_diadiem_id));
    $edit_diadiem = $statement_edit_diadiem->fetch(PDO::FETCH_ASSOC);
}

// Xử lý POST request khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tiếp tục phần xử lý dữ liệu như trong đoạn mã trước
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
        $error[] = 'DD_ANH';
    } else {
        $DD_ANH = $_POST['DD_ANH'];
    }




    if (empty($error)) {
        //Lay du lieu tu form        
        // Tắt ràng buộc khóa ngoại
        $db->exec('SET FOREIGN_KEY_CHECKS=0');
            
        $query = "UPDATE diadiem SET DD_ID='$DD_ID', DD_TEN='$DD_TEN', ";
        if ($DD_LOAI != null || $DD_LOAI != '') $query .= "DD_LOAI='$DD_LOAI',";
        $query .= "DD_VIDO = '$DD_VIDO', DD_KINHDO='$DD_KINHDO', DD_ANH='$DD_ANH' WHERE DD_ID='$DD_ID' ";

        //Thuc thi cau truy van
        $count=$db->exec($query);

        $db->exec('SET FOREIGN_KEY_CHECKS=1');
        if($count>0){
            header("location:index.php?page=qldd");
        }
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Sửa thông tin địa điểm</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã địa điểm</label>
                    <div class="controls">
                        <input type="text" name="DD_ID" class="span6" value="<?php echo isset($edit_diadiem['DD_ID']) ? $edit_diadiem['DD_ID'] : ''; ?>" readonly />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tên địa điểm</label>
                    <div class="controls">
                        <input type="text" name="DD_TEN" class="span6" value="<?php echo isset($edit_diadiem['DD_TEN']) ? $edit_diadiem['DD_TEN'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Loại địa điểm</label>
                    <div class="controls">
                        <select name="DD_LOAI" class="span6">
                            <option value="school" <?php if (isset($edit_diadiem['DD_LOAI']) && $edit_diadiem['DD_LOAI'] == 'school') echo 'selected'; ?>>Trường học</option>
                            <option value="hospital" <?php if (isset($edit_diadiem['DD_LOAI']) && $edit_diadiem['DD_LOAI'] == 'hospital') echo 'selected'; ?>>Bệnh viện</option>
                            <option value="market" <?php if (isset($edit_diadiem['DD_LOAI']) && $edit_diadiem['DD_LOAI'] == 'market') echo 'selected'; ?>>Cửa hàng</option>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Vĩ độ</label>
                    <div class="controls">
                        <input type="text" name="DD_VIDO" class="span6" value="<?php echo isset($edit_diadiem['DD_VIDO']) ? $edit_diadiem['DD_VIDO'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Kinh độ</label>
                    <div class="controls">
                        <input type="text" name="DD_KINHDO" class="span6" value="<?php echo isset($edit_diadiem['DD_KINHDO']) ? $edit_diadiem['DD_KINHDO'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Hình ảnh</label>
                    <div class="controls">
                        <input type="text" name="DD_ANH" class="span6" value="<?php echo isset($edit_diadiem['DD_ANH']) ? $edit_diadiem['DD_ANH'] : ''; ?>" />
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn-inverse">Lưu thay đổi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
