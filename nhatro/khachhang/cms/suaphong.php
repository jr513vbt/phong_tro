<?php
include 'includes/connect.php';

// Lấy danh sách nhà trọ từ bảng nhatro
$query_nhatro = "SELECT * FROM nhatro";
$nhatro_result = $db->query($query_nhatro);
$nhatro_data = $nhatro_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách kiểu phòng từ bảng kieuphong
$query_kieuphong = "SELECT * FROM kieuphong";
$kieuphong_result = $db->query($query_kieuphong);
$kieuphong_data = $kieuphong_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách loại phòng từ bảng loaiphong
$query_loaiphong = "SELECT * FROM loaiphong";
$loaiphong_result = $db->query($query_loaiphong);
$loaiphong_data = $loaiphong_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách trạng thái phòng từ bảng trangthai
$query_trangthai = "SELECT * FROM trangthai";
$trangthai_result = $db->query($query_trangthai);
$trangthai_data = $trangthai_result->fetchAll(PDO::FETCH_ASSOC);


// Khởi tạo biến chứa dữ liệu cũ
$old_data = array();

// Biến để lưu thông tin cần sửa
$edit_phong = null;

// Kiểm tra xem có yêu cầu sửa không và lấy thông tin của chủ trọ cần sửa
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $edit_phong_id = $_GET['id'];
    $query_edit_phong = "SELECT * FROM phong WHERE P_ID = :P_ID";
    $statement_edit_phong = $db->prepare($query_edit_phong);
    $statement_edit_phong->execute(array(':P_ID' => $edit_phong_id));
    $edit_phong = $statement_edit_phong->fetch(PDO::FETCH_ASSOC);
}


// Kiểm tra nếu là yêu cầu chỉnh sửa
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Truy vấn dữ liệu cũ từ cơ sở dữ liệu
    $query_get_info = "SELECT * FROM phong WHERE P_ID = '$id'";
    $get_info_result = $db->query($query_get_info);
    $old_data = $get_info_result->fetch(PDO::FETCH_ASSOC);
}

// Xử lý khi nhấn nút "Thêm mới" hoặc "Sửa"    $P_ID = trim($_POST['P_ID'] ?? '');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý dữ liệu và thêm/sửa vào cơ sở dữ liệu
    $P_ID = $_POST['P_ID'];
    $P_NT = $_POST['P_NT'];
    $P_TEN = $_POST['P_TEN'];
    $P_MOTA = $_POST['P_MOTA'];
    $P_KIEUPHONG = $_POST['P_KIEUPHONG'];
    $P_LOAIPHONG = $_POST['P_LOAIPHONG'];
    $P_TT = $_POST['P_TT'];


    // Cập nhật dữ liệu vào cơ sở dữ liệu
    $query_update = "UPDATE phong 
                    SET P_NT = '$P_NT', P_TEN = '$P_TEN', P_MOTA = '$P_MOTA',
                    P_KIEUPHONG = '$P_KIEUPHONG', P_LOAIPHONG = '$P_LOAIPHONG', P_TT = '$P_TT' ";
    $query_update .= " WHERE P_ID = '$P_ID'";

    $update_result = $db->exec($query_update);
    if ($update_result) {
        // Thông báo thành công
        header('Location: index.php?page=dspt');
        exit;
    } else {
        // Thông báo lỗi nếu cập nhật không thành công
        $error_message = "Có lỗi xảy ra. Vui lòng thử lại sau.";
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Sửa trọ</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <!-- Mã phòng trọ -->
                <div class="control-group">
                    <label class="control-label">Mã phòng trọ</label>
                    <div class="controls">
                        <input type="text" name="P_ID" class="span6" value="<?php echo isset($old_data['P_ID']) ? $old_data['P_ID'] : ''; ?>" readonly/>
                    </div>
                </div>                
                <div class="control-group">
                    <label class="control-label">Mã nhà trọ</label>
                    <div class="controls">
                        <select name="P_NT" class="span6">                            
                            <?php foreach ($nhatro_data as $nhatro) : ?>
                                <option value="<?php echo $nhatro['NT_ID']; ?>"
                                <?php echo isset($edit_phong['P_NT']) && $edit_phong['P_NT'] == $nhatro['NT_ID'] ? 'selected' : ''; ?>>
                                    <?php echo $nhatro['NT_TEN']." người"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tên phòng trọ</label>
                    <div class="controls">
                        <input type="text" name="P_TEN" class="span6" value="<?php echo isset($old_data['P_TEN']) ? $old_data['P_TEN'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Mô tả</label>
                    <div class="controls">
                        <input type="text" name="P_MOTA" class="span6" value="<?php echo isset($old_data['P_MOTA']) ? $old_data['P_MOTA'] : ''; ?>" />
                    </div>
                </div>
                
                <div class="control-group">
                    <label class="control-label">Kiểu phòng</label>
                    <div class="controls">
                        <select name="P_KIEUPHONG" class="span6">                            
                            <?php foreach ($kieuphong_data as $kieuphong) : ?>
                                <option value="<?php echo $kieuphong['KP_ID']; ?>"
                                <?php echo isset($edit_phong['P_KIEUPHONG']) && $edit_phong['P_KIEUPHONG'] == $kieuphong['KP_ID'] ? 'selected' : ''; ?>>
                                    <?php echo $kieuphong['KP_SONGUOI']." người"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Loại phòng</label>
                    <div class="controls">
                        <select name="P_LOAIPHONG" class="span6">
                            <?php foreach ($loaiphong_data as $loaiphong) : ?>
                                <option value="<?php echo $loaiphong['LP_ID']; ?>"
                                <?php echo isset($edit_phong['P_LOAIPHONG']) && $edit_phong['P_LOAIPHONG'] == $loaiphong['LP_ID'] ? 'selected' : ''; ?>>
                                    <?php echo $loaiphong['LP_DIENTICH']." m²"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tình trạng phòng</label>
                    <div class="controls">
                        <select name="P_TT" class="span6">
                            <?php foreach ($trangthai_data as $trangthai) : ?>
                                <option value="<?php echo $trangthai['TT_ID']; ?>"
                                <?php echo isset($edit_phong['P_TT']) && $edit_phong['P_TT'] == $trangthai['TT_ID'] ? 'selected' : ''; ?>>
                                    <?php echo $trangthai['TT_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>


                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn-inverse">Hoàn tất</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#' + previewId).attr('src', e.target.result).show();
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>