<?php
include 'includes/connect.php';

// Lấy danh sách tài khoản từ bảng taikhoan
$query_taikhoan = "SELECT * FROM taikhoan";
$taikhoan_result = $db->query($query_taikhoan);
$taikhoan_data = $taikhoan_result->fetchAll(PDO::FETCH_ASSOC);

// Biến để lưu thông tin khách hàng cần sửa
$edit_khachhang = null;

// Kiểm tra xem có yêu cầu sửa không và lấy thông tin của khách hàng cần sửa
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $edit_khachhang_id = $_GET['id'];
    $query_edit_khachhang = "SELECT * FROM khachhang WHERE KH_ID = :KH_ID";
    $statement_edit_khachhang = $db->prepare($query_edit_khachhang);
    $statement_edit_khachhang->execute(array(':KH_ID' => $edit_khachhang_id));
    $edit_khachhang = $statement_edit_khachhang->fetch(PDO::FETCH_ASSOC);
}

// Xử lý POST request khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tiếp tục phần xử lý dữ liệu như trong đoạn mã trước
    $error = array();

    if (empty($_POST['KH_ID'])) {
        $error[] = 'KH_ID';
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
        //Lay du lieu tu form        
        // Tắt ràng buộc khóa ngoại
        $db->exec('SET FOREIGN_KEY_CHECKS=0');
            
        $query = "UPDATE khachhang SET TK_USER='$TK_USER', KH_HO='$KH_HO', KH_TEN='$KH_TEN', KH_NGAYSINH = '$KH_NGAYSINH',
        KH_DIACHI='$KH_DIACHI', KH_SDT='$KH_SDT', KH_EMAIL='$KH_EMAIL', KH_GIOITINH='$KH_GIOITINH' WHERE KH_ID='$KH_ID' ";

        //Thuc thi cau truy van
        $count=$db->exec($query);

        $db->exec('SET FOREIGN_KEY_CHECKS=1');
        if($count>0){
            header("location:index.php?page=dskh");
        }
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Sửa thông tin khách hàng</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">ID Khách hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_ID" class="span6" value="<?php echo isset($edit_khachhang['KH_ID']) ? $edit_khachhang['KH_ID'] : ''; ?>" readonly />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tài khoản</label>
                    <div class="controls">
                        <select name="TK_USER" class="span6">
                            <?php foreach ($taikhoan_data as $taikhoan) : ?>
                                <option value="<?php echo $taikhoan['TK_USER']; ?>" <?php echo isset($edit_khachhang['TK_USER']) && $edit_khachhang['TK_USER'] == $taikhoan['TK_USER'] ? 'selected' : ''; ?>><?php echo $taikhoan['TK_USER']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Họ khách hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_HO" class="span6" value="<?php echo isset($edit_khachhang['KH_HO']) ? $edit_khachhang['KH_HO'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tên khách hàng</label>
                    <div class="controls">
                        <input type="text" name="KH_TEN" class="span6" value="<?php echo isset($edit_khachhang['KH_TEN']) ? $edit_khachhang['KH_TEN'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="date" name="KH_NGAYSINH" class="span6" value="<?php echo isset($edit_khachhang['KH_NGAYSINH']) ? $edit_khachhang['KH_NGAYSINH'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Địa chỉ</label>
                    <div class="controls">
                        <input type="text" name="KH_DIACHI" class="span6" value="<?php echo isset($edit_khachhang['KH_DIACHI']) ? $edit_khachhang['KH_DIACHI'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Số điện thoại</label>
                    <div class="controls">
                        <input type="text" name="KH_SDT" class="span6" value="<?php echo isset($edit_khachhang['KH_SDT']) ? $edit_khachhang['KH_SDT'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="text" name="KH_EMAIL" class="span6" value="<?php echo isset($edit_khachhang['KH_EMAIL']) ? $edit_khachhang['KH_EMAIL'] : ''; ?>" />
                    </div>
                </div><div class="control-group">
                    <label class="control-label">Ngày sinh</label>
                    <div class="controls">
                        <input type="text" name="KH_GIOITINH" class="span6" value="<?php echo isset($edit_khachhang['KH_GIOITINH']) ? $edit_khachhang['KH_GIOITINH'] : ''; ?>" />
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
