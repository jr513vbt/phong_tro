<?php
include 'includes/connect.php';

// Khởi tạo biến chứa dữ liệu cũ
$old_data = array();
$conn = mysqli_connect("localhost", "root", "", "phong_tro");

// Kiểm tra nếu là yêu cầu chỉnh sửa
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $p_id = $id;
    $sqlRoom = "SELECT * FROM phong WHERE P_ID = $p_id";
    $resultRoom = mysqli_query($conn, $sqlRoom); 
    while ($rowRoom = mysqli_fetch_assoc($resultRoom)) 
        $nt_id = $rowRoom['P_NT'];

    // Truy vấn dữ liệu cũ từ cơ sở dữ liệu
    $query_get_info = " SELECT * FROM phong
                            JOIN giaphong ON phong.P_ID = giaphong.GP_P
                            JOIN hinh ON phong.P_ID = hinh.HINH_PHONG
                            JOIN nhatro ON phong.P_NT = nhatro.NT_ID
                        WHERE phong.P_ID = '$id' AND hinh.HINH_NT = '$nt_id' ";
    $get_info_result = $db->query($query_get_info);
    $old_data = $get_info_result->fetch(PDO::FETCH_ASSOC);
    /*
    p_id p_nt 
    gp_gia gp_ghichu gp_thoidiem 
    hinh_nt hinh_phong hinh_ten
    gd_id hinh_id
    //*/
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý dữ liệu và thêm/sửa vào cơ sở dữ liệu
    $p_id = $_POST['P_ID'];
    $p_nt = $_POST['P_NT'];
    $gp_gia = $_POST['GP_GIA'];
    $gp_ghichu = $_POST['GP_GHICHU'];

    $now = date("Y-m-d");
    $gp_thoidiem = $now;
    
    $hinh_nt = $_POST['P_NT'];
    $hinh_phong = $_POST['P_ID'];
    $hinh_ten = $_POST['HINH_TEN'];
    
    $gd_id = $_POST['GP_ID'];
    $hinh_id = $_POST['HINH_ID'];
    
    // print_r($_POST);
    

    // Kiểm tra và xử lý hình ảnh
    $uploadDir = '../../uploads/';
    $imagePaths = array();
        $fieldName = "HINH_TEN";
        if ($_FILES[$fieldName]['name'] != '') {
            $fileName = basename($_FILES[$fieldName]['name']);
            $nameFile = "uploads/".$fileName;
            $uploadFile = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadFile)) {
                $imagePaths[$fieldName] = $nameFile;
            }
        }

    // Cập nhật đường dẫn hình ảnh vào cơ sở dữ liệu
    foreach ($imagePaths as $fieldName => $imagePath) {
        $old_data[$fieldName] = $imagePath;
    }

    // Cập nhật dữ liệu vào cơ sở dữ liệu
    $query_hinh = "UPDATE hinh 
                    SET HINH_NT = '$hinh_nt', HINH_PHONG = '$hinh_phong'";
    foreach ($imagePaths as $fieldName => $imagePath) {
        $query_hinh .= ", $fieldName = '$imagePath'";
    }
    $query_hinh .= " WHERE HINH_ID = '$hinh_id'";
    $hinh_result = $db->exec($query_hinh);

    $sqlGiaPhong = mysqli_query($conn, 
    "    UPDATE giaphong 
                    SET GP_GIA = '{$gp_gia}', GP_GHICHU = '{$gp_ghichu}', GP_THOIDIEM = '{$gp_thoidiem}'
                WHERE GP_ID = '{$gd_id}'
            ");


    if ($hinh_result && $sqlGiaPhong) {
        // Redirect hoặc thông báo thành công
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
                <h3>Thông tin phòng chi tiết</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <div class="control-group">
                    <label class="control-label">Mã phòng</label>
                    <div class="controls">
                        <input type="text" name="P_ID" class="span6" value="<?php echo isset($old_data['P_ID']) ? $old_data['P_ID'] : ''; ?>" readonly />
                        <input type="hidden" name="P_NT" class="span6" value="<?php echo isset($old_data['P_NT']) ? $old_data['P_NT'] : ''; ?>" />
                        <input type="hidden" name="GP_ID" class="span6" value="<?php echo isset($old_data['GP_ID']) ? $old_data['GP_ID'] : ''; ?>" />
                        <input type="hidden" name="HINH_ID" class="span6" value="<?php echo isset($old_data['HINH_ID']) ? $old_data['HINH_ID'] : ''; ?>" />
                    </div>
                </div>


                <!-- Các trường khác trong form -->
                <div class="control-group">
                    <label class="control-label">Giá phòng</label>
                    <div class="controls">
                        <input type="text" name="GP_GIA" class="span6" value="<?php echo isset($old_data['GP_GIA']) ? $old_data['GP_GIA'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ghi chú</label>
                    <div class="controls">
                        <input type="text" name="GP_GHICHU" class="span6" value="<?php echo isset($old_data['GP_GHICHU']) ? $old_data['GP_GHICHU'] : ''; ?>" />
                    </div>
                </div>
                
                <!-- Upload hình ảnh -->
                <div class="control-group">
                    <label class="control-label">Hình ảnh</label>
                    <div class="controls"> <?php $pathToUpLoads = "../../"; ?>
                        <input type="file" name="HINH_TEN" class="span6" onchange="previewImage(this, 'image1_preview')">
                        <img id="image1_preview" src="<?php echo $pathToUpLoads; echo isset($old_data['HINH_TEN']) ? $old_data['HINH_TEN'] : '#'; ?>" 
                                alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; 
                                <?php echo isset($old_data['HINH_TEN']) ? 'display: inline;' : 'display: none;'; ?>">
                        <input type="hidden" name="HINH_TEN" class="span6" value="<?php echo $pathToUpLoads; echo isset($old_data['HINH_TEN']) ? $old_data['HINH_TEN'] : '#'; ?>">
                    </div>
                </div>


                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn-inverse">Cập nhật</button>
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