<?php
include 'includes/connect.php';

// Lấy danh sách tài khoản từ bảng taikhoan
$query_taikhoan = "SELECT * FROM taikhoan";
$taikhoan_result = $db->query($query_taikhoan);
$taikhoan_data = $taikhoan_result->fetchAll(PDO::FETCH_ASSOC);

// Biến để lưu thông tin chủ trọ cần sửa
$edit_chutro = null;

// Kiểm tra xem có yêu cầu sửa không và lấy thông tin của chủ trọ cần sửa
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $edit_chutro_id = $_GET['id'];
    $query_edit_chutro = "SELECT * FROM chutro WHERE CT_ID = :CT_ID";
    $statement_edit_chutro = $db->prepare($query_edit_chutro);
    $statement_edit_chutro->execute(array(':CT_ID' => $edit_chutro_id));
    $edit_chutro = $statement_edit_chutro->fetch(PDO::FETCH_ASSOC);
}

// Xử lý POST request khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tiếp tục phần xử lý dữ liệu như trong đoạn mã trước
    $error = array();

    if (empty($_POST['CT_ID'])) {
        $error[] = 'CT_ID';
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
        //Lay du lieu tu form        
        // Tắt ràng buộc khóa ngoại
        $db->exec('SET FOREIGN_KEY_CHECKS=0');
            
        $query = "UPDATE chutro SET TK_USER='$TK_USER', CT_HO='$CT_HO', CT_TEN='$CT_TEN', CT_NGAYSINH = '$CT_NGAYSINH',
        CT_DIACHI='$CT_DIACHI', CT_SDT='$CT_SDT', CT_EMAIL='$CT_EMAIL', CT_GIOITINH='$CT_GIOITINH' WHERE CT_ID='$CT_ID' ";

        //Thuc thi cau truy van
        $count=$db->exec($query);

        $db->exec('SET FOREIGN_KEY_CHECKS=1');
        if($count>0){
            header("location:index.php?page=dsct");
        }
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Sửa thông tin chủ trọ</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">ID chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_ID" class="span6" value="<?php echo isset($edit_chutro['CT_ID']) ? $edit_chutro['CT_ID'] : ''; ?>" readonly />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tài khoản</label>
                    <div class="controls">
                        <select name="TK_USER" class="span6">
                            <?php foreach ($taikhoan_data as $taikhoan) : ?>
                                <option value="<?php echo $taikhoan['TK_USER']; ?>" <?php echo isset($edit_chutro['TK_USER']) && $edit_chutro['TK_USER'] == $taikhoan['TK_USER'] ? 'selected' : ''; ?>><?php echo $taikhoan['TK_USER']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Họ chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_HO" class="span6" value="<?php echo isset($edit_chutro['CT_HO']) ? $edit_chutro['CT_HO'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tên chủ trọ</label>
                    <div class="controls">
                        <input type="text" name="CT_TEN" class="span6" value="<?php echo isset($edit_chutro['CT_TEN']) ? $edit_chutro['CT_TEN'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="date" name="CT_NGAYSINH" class="span6" value="<?php echo isset($edit_chutro['CT_NGAYSINH']) ? $edit_chutro['CT_NGAYSINH'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Địa chỉ</label>
                    <div class="controls">
                        <input type="text" name="CT_DIACHI" class="span6" value="<?php echo isset($edit_chutro['CT_DIACHI']) ? $edit_chutro['CT_DIACHI'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Số điện thoại</label>
                    <div class="controls">
                        <input type="text" name="CT_SDT" class="span6" value="<?php echo isset($edit_chutro['CT_SDT']) ? $edit_chutro['CT_SDT'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="text" name="CT_EMAIL" class="span6" value="<?php echo isset($edit_chutro['CT_EMAIL']) ? $edit_chutro['CT_EMAIL'] : ''; ?>" />
                    </div>
                </div><div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="text" name="CT_GIOITINH" class="span6" value="<?php echo isset($edit_chutro['CT_GIOITINH']) ? $edit_chutro['CT_GIOITINH'] : ''; ?>" />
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
