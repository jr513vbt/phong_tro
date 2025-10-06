<?php
include 'includes/connect.php';

$query_nhatro = "SELECT * FROM nhatro";
$nhatro_result = $db->query($query_nhatro);
$nhatro_data = $nhatro_result->fetchAll(PDO::FETCH_ASSOC);

$query_diadiem = "SELECT * FROM diadiem";
$diadiem_result = $db->query($query_diadiem);
$diadiem_data = $diadiem_result->fetchAll(PDO::FETCH_ASSOC);

// Biến để lưu thông tin cần sửa
$edit_khoangcach = null;

// Kiểm tra xem có yêu cầu sửa không và lấy thông tin của chủ trọ cần sửa
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $edit_khoangcach_id = $_GET['id'];
    $query_edit_khoangcach = "SELECT * FROM khoangcach WHERE KC_ID = :KC_ID";
    $statement_edit_khoangcach = $db->prepare($query_edit_khoangcach);
    $statement_edit_khoangcach->execute(array(':KC_ID' => $edit_khoangcach_id));
    $edit_khoangcach = $statement_edit_khoangcach->fetch(PDO::FETCH_ASSOC);
}

// Xử lý POST request khi submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tiếp tục phần xử lý dữ liệu như trong đoạn mã trước
    $error = array();

    if (empty($_POST['KC_ID'])) {
        // $error[] = 'KC_ID';
        $KC_ID = "null";
    } else {
        $KC_ID = $_POST['KC_ID'];
    }
    if (empty($_POST['KC_NT'])) {
        $error[] = 'KC_NT';
    } else {
        $KC_NT = $_POST['KC_NT'];
    }
    if (empty($_POST['KC_DD'])) {
        $error[] = 'KC_DD';
    } else {
        $KC_DD = $_POST['KC_DD'];
    }

    if (empty($_POST['KC_KC'])) {
        $error[] = 'KC_KC';
    } else {
        $KC_KC = $_POST['KC_KC'];
    }


    if (empty($error)) {
        //Lay du lieu tu form        
        // Tắt ràng buộc khóa ngoại
        $db->exec('SET FOREIGN_KEY_CHECKS=0');
            
        $query = "UPDATE khoangcach SET KC_ID='$KC_ID', KC_NT='$KC_NT', KC_DD='$KC_DD', 
                                        KC_KC='$KC_KC' WHERE KC_ID='$KC_ID' ";

        //Thuc thi cau truy van
        $count=$db->exec($query);

        $db->exec('SET FOREIGN_KEY_CHECKS=1');
        if($count>0){
            header("location:index.php?page=qlkc");
        }
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Sửa thông tin khoảng cách</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã khoảng cách</label>
                    <div class="controls">
                        <input type="text" name="KC_ID" class="span6" value="<?php echo isset($edit_khoangcach['KC_ID']) ? $edit_khoangcach['KC_ID'] : ''; ?>" readonly />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Nhà trọ</label>
                    <div class="controls">
                        <select name="KC_NT" class="span6">
                            <?php foreach ($nhatro_data as $nhatro) : ?>
                                <option value="<?php echo $nhatro['NT_ID']; ?>" <?php echo isset($edit_khoangcach['KC_NT']) && $edit_khoangcach['KC_NT'] == $nhatro['NT_ID'] ? 'selected' : ''; ?>><?php echo $nhatro['NT_ID']; ?></option>
                            <?php endforeach; ?> 
                        </select>                       
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Địa điểm</label>
                    <div class="controls">
                        <select name="KC_DD" class="span6">
                            <?php foreach ($diadiem_data as $diadiem) : ?>
                                <option value="<?php echo $diadiem['DD_ID']; ?>" <?php echo isset($edit_khoangcach['KC_DD']) && $edit_khoangcach['KC_DD'] == $diadiem['DD_ID'] ? 'selected' : ''; ?>><?php echo $diadiem['DD_ID']; ?></option>
                            <?php endforeach; ?> 
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Khoảng cáh (km)</label>
                    <div class="controls">
                        <input type="text" name="KC_KC" class="span6" value="<?php echo isset($edit_khoangcach['KC_KC']) ? $edit_khoangcach['KC_KC'] : ''; ?>" />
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
