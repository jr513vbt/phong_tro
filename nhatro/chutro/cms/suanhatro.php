<?php
include 'includes/connect.php';

// Lấy danh sách loại nhà trọ từ bảng loaitro
$query_loaitro = "SELECT * FROM loaitro";
$loaitro_result = $db->query($query_loaitro);
$loaitro_data = $loaitro_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách thành phố từ bảng tinh_tp
$query_tinh_tp = "SELECT * FROM tinh_tp";
$tinh_tp_result = $db->query($query_tinh_tp);
$tinh_tp_data = $tinh_tp_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách quận huyện từ bảng quanhuyen
$query_quanhuyen = "SELECT * FROM quanhuyen";
$quanhuyen_result = $db->query($query_quanhuyen);
$quanhuyen_data = $quanhuyen_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách phường xã từ bảng phuong_xa
$query_phuong_xa = "SELECT * FROM phuong_xa";
$phuong_xa_result = $db->query($query_phuong_xa);
$phuong_xa_data = $phuong_xa_result->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh sách chủ trọ từ bảng chutro
$query_chutro = "SELECT * FROM chutro";
$chutro_result = $db->query($query_chutro);
$chutro_data = $chutro_result->fetchAll(PDO::FETCH_ASSOC);


// Khởi tạo biến chứa dữ liệu cũ
$old_data = array();

// Kiểm tra nếu là yêu cầu chỉnh sửa
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Truy vấn dữ liệu cũ từ cơ sở dữ liệu
    $query_get_info = "SELECT * FROM nhatro WHERE NT_ID = '$id'";
    $get_info_result = $db->query($query_get_info);
    $old_data = $get_info_result->fetch(PDO::FETCH_ASSOC);
}

// Xử lý khi nhấn nút "Thêm mới" hoặc "Sửa"    $NT_ID = trim($_POST['NT_ID'] ?? '');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý dữ liệu và thêm/sửa vào cơ sở dữ liệu
    $NT_ID = $_POST['NT_ID'];
    $NT_TEN = $_POST['NT_TEN'];
    $tp_id = $_POST['TP_ID'];
    $qh_id = $_POST['QH_ID'];
    $phuong_id = $_POST['PHUONG_ID'];
    $NT_DIACHI = $_POST['NT_DIACHI'];
    $NT_VIDO = $_POST['NT_VIDO'];
    $NT_KINHDO = $_POST['NT_KINHDO'];
    $NT_CHU = $_POST['NT_CHU'];
    $NT_MOTA = $_POST['NT_MOTA'];
    $NT_NGAYDANG = $_POST['NT_NGAYDANG'];

    // Kiểm tra và xử lý hình ảnh
    $uploadDir = 'uploads/';
    $imagePaths = array();
    // for ($i = 1; $i <= 3; $i++) {
    //     $fieldName = "NTRO_HINHANH_$i";
    //     if ($_FILES[$fieldName]['name'] != '') {
    //         $fileName = basename($_FILES[$fieldName]['name']);
    //         $uploadFile = $uploadDir . $fileName;
    //         if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadFile)) {
    //             $imagePaths[$fieldName] = $uploadFile;
    //         }
    //     }
    // }

    // Cập nhật đường dẫn hình ảnh vào cơ sở dữ liệu
    // foreach ($imagePaths as $fieldName => $imagePath) {
    //     $old_data[$fieldName] = $imagePath;
    // }

    // Cập nhật dữ liệu vào cơ sở dữ liệu
    $query_update = "UPDATE nhatro 
                    SET NT_TEN = '$NT_TEN', NT_TP = '$tp_id', NT_QH = '$qh_id', NT_PX = '$phuong_id', 
                    NT_DIACHI = '$NT_DIACHI', NT_VIDO = '$NT_VIDO', NT_KINHDO = '$NT_KINHDO', NT_CHU = '$NT_CHU', 
                    NT_MOTA = '$NT_MOTA', NT_NGAYDANG = '$NT_NGAYDANG'";
    // foreach ($imagePaths as $fieldName => $imagePath) {
    //     $query_update .= ", $fieldName = '$imagePath'";
    // }
    $query_update .= " WHERE NT_ID = '$NT_ID'";

    $update_result = $db->exec($query_update);
    if ($update_result) {
        // Thông báo thành công
        header('Location: index.php?page=dsnt');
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
                <!-- Mã nhà trọ -->
                <div class="control-group">
                    <label class="control-label">Mã nhà trọ</label>
                    <div class="controls">
                        <input type="text" name="NT_ID" class="span6" value="<?php echo isset($old_data['NT_ID']) ? $old_data['NT_ID'] : ''; ?>" readonly/>
                    </div>
                </div>                
                <div class="control-group">
                    <label class="control-label">Tên nhà trọ</label>
                    <div class="controls">
                        <input type="text" name="NT_TEN" class="span6" value="<?php echo isset($old_data['NT_TEN']) ? $old_data['NT_TEN'] : ''; ?>" />
                    </div>
                </div>
                
                <div class="control-group">
                    <label class="control-label">Thành phố</label>
                    <div class="controls">
                        <select name="TP_ID" class="span6">
                            <?php foreach ($tinh_tp_data as $tinh_tp) : ?>
                                <option value="<?php echo $tinh_tp['TP_ID']; ?>">
                                    <?php echo $tinh_tp['TP_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Quận huyện</label>
                    <div class="controls">
                        <select name="QH_ID" class="span6">
                            <?php foreach ($quanhuyen_data as $quanhuyen) : ?>
                                <option value="<?php echo $quanhuyen['QH_ID']; ?>" data-city="<?php echo $quanhuyen['TP_ID']; ?>">
                                    <?php echo $quanhuyen['QH_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Phường xã</label>
                    <div class="controls">
                        <select name="PHUONG_ID" class="span6">
                            <?php foreach ($phuong_xa_data as $phuong_xa) : ?>
                                <option value="<?php echo $phuong_xa['PX_ID']; ?>" data-district="<?php echo $phuong_xa['QH_ID']; ?>">
                                    <?php echo $phuong_xa['PX_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Địa chỉ</label>
                    <div class="controls">
                        <input type="text" name="NT_DIACHI" class="span6" value="<?php echo isset($old_data['NT_DIACHI']) ? $old_data['NT_DIACHI'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Vĩ độ</label>
                    <div class="controls">
                        <input type="text" name="NT_VIDO" class="span6" value="<?php echo isset($old_data['NT_VIDO']) ? $old_data['NT_VIDO'] : ''; ?>" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Kinh độ</label>
                    <div class="controls">
                        <input type="text" name="NT_KINHDO" class="span6" value="<?php echo isset($old_data['NT_KINHDO']) ? $old_data['NT_KINHDO'] : ''; ?>" />
                    </div>
                </div>

                <!-- Upload hình ảnh -->
                <!-- <div class="control-group">
                    <label class="control-label">Hình ảnh 1</label>
                    <div class="controls"> <?php //$pathToUpLoads = "../../"; ?>
                        <input type="file" name="NTRO_HINHANH_1" class="span6" onchange="previewImage(this, 'image1_preview')">
                        <img id="image1_preview" src="<?php //echo $pathToUpLoads; echo isset($old_data['NTRO_HINHANH_1']) ? $old_data['NTRO_HINHANH_1'] : '#'; ?>" alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; <?php //echo isset($old_data['NTRO_HINHANH_1']) ? 'display: inline;' : 'display: none;'; ?>">
                    </div>
                </div> -->
                <!-- Hình ảnh 2 -->
                <!-- <div class="control-group">
                    <label class="control-label">Hình ảnh 2</label>
                    <div class="controls">
                        <input type="file" name="NTRO_HINHANH_2" class="span6" onchange="previewImage(this, 'image2_preview')">
                        <img id="image2_preview" src="<?php //echo $pathToUpLoads; echo isset($old_data['NTRO_HINHANH_2']) ? $old_data['NTRO_HINHANH_2'] : '#'; ?>" alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; <?php //echo isset($old_data['NTRO_HINHANH_2']) ? 'display: inline;' : 'display: none;'; ?>">
                    </div>
                </div> -->

                
                <div class="control-group">
                    <label class="control-label">Chủ trọ</label>
                    <div class="controls">
                        <select name="NT_CHU" class="span6">
                            <?php foreach ($chutro_data as $chutro) : ?>
                                <option value="<?php echo $chutro['CT_ID']; ?>" <?php echo ($old_data['NT_CHU'] == $chutro['CT_ID']) ? 'selected' : ''; ?>>
                                    <?php echo $chutro['CT_HO']." ".$chutro['CT_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="control-group">
                    <label class="control-label">Mô tả</label>
                    <div class="controls">
                        <input type="text" name="NT_MOTA" class="span6" value="<?php echo isset($old_data['NT_MOTA']) ? $old_data['NT_MOTA'] : ''; ?>" />
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Ngày đăng</label>
                    <div class="controls">
                        <input type="text" name="NT_NGAYDANG" class="span6" value="<?php echo isset($old_data['NT_NGAYDANG']) ? $old_data['NT_NGAYDANG'] : ''; ?>" />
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var thanhPhoSelect = document.querySelector('select[name="TP_ID"]');
        var quanHuyenSelect = document.querySelector('select[name="QH_ID"]');
        var phuongXaSelect = document.querySelector('select[name="PHUONG_ID"]');

        // Ẩn tất cả các tùy chọn quận huyện và phường xã ban đầu
        Array.from(quanHuyenSelect.options).slice(1).forEach(function(option) {
            option.style.display = 'none';
        });
        Array.from(phuongXaSelect.options).slice(1).forEach(function(option) {
            option.style.display = 'none';
        });

        // Xử lý sự kiện khi người dùng chọn thành phố
        thanhPhoSelect.addEventListener("change", function() {
            var selectedTP_ID = this.value;

            // Ẩn tất cả các tùy chọn quận huyện và phường xã
            Array.from(quanHuyenSelect.options).slice(1).forEach(function(option) {
                option.style.display = 'none';
            });
            Array.from(phuongXaSelect.options).slice(1).forEach(function(option) {
                option.style.display = 'none';
            });

            // Hiển thị các tùy chọn quận huyện tương ứng với thành phố được chọn
            Array.from(quanHuyenSelect.options).forEach(function(option) {
                if (option.getAttribute('data-city') === selectedTP_ID || option.getAttribute('data-city') === 'all') {
                    option.style.display = '';
                }
            });
        });

        // Xử lý sự kiện khi người dùng chọn quận huyện
        quanHuyenSelect.addEventListener("change", function() {
            var selectedQH_ID = this.value;

            // Ẩn tất cả các tùy chọn phường xã
            Array.from(phuongXaSelect.options).slice(1).forEach(function(option) {
                option.style.display = 'none';
            });

            // Hiển thị các tùy chọn phường xã tương ứng với quận huyện được chọn
            Array.from(phuongXaSelect.options).forEach(function(option) {
                if (option.getAttribute('data-district') === selectedQH_ID || option.getAttribute('data-district') === 'all') {
                    option.style.display = '';
                }
            });
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Lấy các select element
        var thanhPhoSelect = document.querySelector('select[name="TP_ID"]');
        var quanHuyenSelect = document.querySelector('select[name="QH_ID"]');
        var phuongXaSelect = document.querySelector('select[name="PHUONG_ID"]');

        // Xử lý sự kiện khi trang được tải lại
        handleLoadEvent();

        // Xử lý sự kiện khi người dùng chọn thành phố
        thanhPhoSelect.addEventListener("change", function() {
            var selectedTP_ID = this.value;
            // Xử lý hiển thị các quận huyện tương ứng
            handleQuanHuyenDisplay(selectedTP_ID);
        });

        // Xử lý sự kiện khi người dùng chọn quận huyện
        quanHuyenSelect.addEventListener("change", function() {
            var selectedQH_ID = this.value;
            // Xử lý hiển thị các phường xã tương ứng
            handlePhuongXaDisplay(selectedQH_ID);
        });

        // Hàm xử lý sự kiện khi trang được tải lại
        function handleLoadEvent() {
            // Lấy dữ liệu cũ của thành phố, quận huyện và phường xã
            var oldTP_ID = "<?php echo $old_data['TP_ID']; ?>";
            var oldQH_ID = "<?php echo $old_data['QH_ID']; ?>";
            var oldPHUONG_ID = "<?php echo $old_data['PHUONG_ID']; ?>";

            // Chọn các tùy chọn tương ứng với dữ liệu cũ
            thanhPhoSelect.value = oldTP_ID;
            handleQuanHuyenDisplay(oldTP_ID);
            quanHuyenSelect.value = oldQH_ID;
            handlePhuongXaDisplay(oldQH_ID);
            phuongXaSelect.value = oldPHUONG_ID;
        }

        // Hàm xử lý hiển thị các quận huyện tương ứng
        function handleQuanHuyenDisplay(selectedTP_ID) {
            Array.from(quanHuyenSelect.options).forEach(function(option) {
                if (option.getAttribute('data-city') === selectedTP_ID || option.getAttribute('data-city') === 'all') {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        }

        // Hàm xử lý hiển thị các phường xã tương ứng
        function handlePhuongXaDisplay(selectedQH_ID) {
            Array.from(phuongXaSelect.options).forEach(function(option) {
                if (option.getAttribute('data-district') === selectedQH_ID || option.getAttribute('data-district') === 'all') {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        }
    });
</script>