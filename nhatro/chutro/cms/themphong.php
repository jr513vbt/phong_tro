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

$conn = mysqli_connect("localhost", "root", "", "phong_tro");
// Xử lý khi nhấn nút "Thêm mới"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    // Kiểm tra và lấy dữ liệu từ form
    // $P_ID = trim($_POST['P_ID'] ?? '');
    $P_NT = trim($_POST['P_NT'] ?? '');
    $P_TEN = trim($_POST['P_TEN'] ?? '');
    $P_MOTA = trim($_POST['P_MOTA'] ?? '');
    $P_KIEUPHONG = trim($_POST['P_KIEUPHONG'] ?? '');
    $P_LOAIPHONG = trim($_POST['P_LOAIPHONG'] ?? '');
    $P_TT = trim($_POST['P_TT'] ?? '');

    if ($P_NT == 0 || $P_NT == null) $P_NT = 1;
    if ($P_KIEUPHONG == 0 || $P_KIEUPHONG == null) $P_KIEUPHONG = 1;
    if ($P_LOAIPHONG == 0 || $P_LOAIPHONG == null) $P_LOAIPHONG = 1;
    if ($P_TT == 0 || $P_TT == null) $P_TT = 1;

    // Nếu không có lỗi, thêm dữ liệu vào cơ sở dữ liệu
    if (empty($error)) {

    // Thêm dữ liệu vào cơ sở dữ liệu $P_ID = trim($_POST['P_ID'] ?? '');
    $insertPhong = mysqli_query($conn, 
    "INSERT INTO phong (P_NT, P_TEN, P_MOTA, P_KIEUPHONG, P_LOAIPHONG, P_TT)
            VALUES ('{$P_NT}', '{$P_TEN}', '{$P_MOTA}', '{$P_KIEUPHONG}', '{$P_LOAIPHONG}', '{$P_TT}' )
            ");

    if ($insertPhong) {
    // Lấy ID tự động tạo (P_ID)
    $P_ID = mysqli_insert_id($conn);

    $default = "img/phong.jpg";
    $insertHinh = mysqli_query($conn, 
    "INSERT INTO hinh (HINH_NT, HINH_PHONG, HINH_TEN)
            VALUES ('{$P_NT}', '{$P_ID}', '{$default}' )
            ");

    $now = date("Y-m-d");
    $insertGia = mysqli_query($conn, 
    "INSERT INTO giaphong (GP_P, GP_GIA, GP_GHICHU, GP_THOIDIEM)
            VALUES ('{$P_ID}', '{$gp_gia}', 'NULL', '{$now}' )
            ");

        header('Location: index.php?page=dspt');
    }
    }    
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Thêm trọ mới</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <!-- <div class="control-group">
                    <label class="control-label">Mã phòng trọ</label>
                    <div class="controls">
                        <input type="text" name="P_ID" class="span6" />
                        <?php //if (!empty($error) && in_array('P_ID', $error)) : ?>
                            <span class="errors">Mời nhập thông tin !</span>
                        <?php //endif; ?>
                    </div>
                </div> -->
                <div class="control-group">
                    <label class="control-label">Mã nhà trọ</label>
                    <div class="controls">
                        <select name="P_NT" class="span6">
                            <?php foreach ($nhatro_data as $nhatro) : ?>
                                <option value="<?php echo $nhatro['NT_ID']; ?>">
                                    <?php echo $nhatro['NT_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Tên phòng trọ</label>
                    <div class="controls">
                        <input type="text" name="P_TEN" class="span6" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Mô tả</label>
                    <div class="controls">
                        <input type="text" name="P_MOTA" class="span6" />
                    </div>
                </div>

                <!-- Các trường khác trong form -->
                <div class="control-group">
                    <label class="control-label">Kiểu phòng</label>
                    <div class="controls">
                        <select name="KP_ID" class="span6">
                            <?php foreach ($kieuphong_data as $kieuphong) : ?>
                                <option value="<?php echo $kieuphong['KP_ID']; ?>">
                                    <?php echo $kieuphong['KP_SONGUOI']." người"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Loại phòng</label>
                    <div class="controls">
                        <select name="LP_ID" class="span6">
                            <?php foreach ($loaiphong_data as $loaiphong) : ?>
                                <option value="<?php echo $loaiphong['LP_ID']; ?>">
                                    <?php echo $loaiphong['LP_DIENTICH']." m²"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Trạng thái</label>
                    <div class="controls">
                        <select name="TT_ID" class="span6">
                            <?php foreach ($trangthai_data as $trangthai) : ?>
                                <option value="<?php echo $trangthai['TT_ID']; ?>">
                                    <?php echo $trangthai['TT_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>




                <!-- Các trường khác trong form -->

                <div class="control-group">
                    <div class="controls">
                        <button type="submit" class="btn-inverse">Thêm mới</button>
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