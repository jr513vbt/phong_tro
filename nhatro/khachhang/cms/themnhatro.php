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

// Xử lý khi nhấn nút "Thêm mới"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    // Kiểm tra và lấy dữ liệu từ form
    $NT_ID = trim($_POST['NT_ID'] ?? '');
    $NT_TEN = trim($_POST['NT_TEN'] ?? '');
    $NT_LOAITRO = trim($_POST['NT_LOAITRO'] ?? '');
    $TP_ID = trim($_POST['NT_TP'] ?? '');
    $QH_ID = trim($_POST['NT_QH'] ?? '');
    $PHUONG_ID = trim($_POST['NT_PX'] ?? '');
    $NT_DIACHI = trim($_POST['NT_DIACHI'] ?? '');
    $NT_VIDO = trim($_POST['NT_VIDO'] ?? '');
    $NT_KINHDO = trim($_POST['NT_KINHDO'] ?? '');
    $NT_CHU = trim($_POST['NT_CHU'] ?? '');
    $NT_SDT = trim($_POST['NT_SDT'] ?? '');
    $NT_MOTA = trim($_POST['NT_MOTA'] ?? '');
    $NT_SONGUOI = trim($_POST['NT_SONGUOI'] ?? '');
    $NT_DIENTICH = trim($_POST['NT_DIENTICH'] ?? '');
    $NT_GIA = trim($_POST['NT_GIA'] ?? '');
    $NT_NGAYDANG = trim($_POST['NT_NGAYDANG'] ?? '');
    $NT_NGAYHETHAN = trim($_POST['NT_NGAYHETHAN'] ?? '');

    // Nếu không có lỗi, thêm dữ liệu vào cơ sở dữ liệu
    if (empty($error)) {
        // Thực hiện xử lý upload hình ảnh (nếu cần)
        $uploadDir = 'C:/xampp/htdocs/t2/uploads/'; // Thư mục lưu trữ hình ảnh
        $path = 'uploads/';
        // if ($_FILES['NTRO_HINHANH_1']['error'] == UPLOAD_ERR_OK && $_FILES['NTRO_HINHANH_2']['error'] == UPLOAD_ERR_OK && $_FILES['NTRO_HINHANH_3']['error'] == UPLOAD_ERR_OK) {
        //     $NTRO_HINHANH_1 = $uploadDir . basename($_FILES['NTRO_HINHANH_1']['name']);
        //     move_uploaded_file($_FILES['NTRO_HINHANH_1']['tmp_name'], $NTRO_HINHANH_1);
        //     if ($NTRO_HINHANH_1 != NULL)
        //         $imagePath1 = $path . basename($_FILES['NTRO_HINHANH_1']['name']);

        //     $NTRO_HINHANH_2 = $uploadDir . basename($_FILES['NTRO_HINHANH_2']['name']);
        //     move_uploaded_file($_FILES['NTRO_HINHANH_2']['tmp_name'], $NTRO_HINHANH_2);
        //     if ($NTRO_HINHANH_2 != NULL)
        //         $imagePath2 = $path . basename($_FILES['NTRO_HINHANH_2']['name']);

        //     $NTRO_HINHANH_3 = $uploadDir . basename($_FILES['NTRO_HINHANH_3']['name']);
        //     move_uploaded_file($_FILES['NTRO_HINHANH_3']['tmp_name'], $NTRO_HINHANH_3);
        //     if ($NTRO_HINHANH_3 != NULL)
        //         $imagePath3 = $path . basename($_FILES['NTRO_HINHANH_3']['name']);
        // }

    // Thêm dữ liệu vào cơ sở dữ liệu $NT_ID = trim($_POST['NT_ID'] ?? '');
    $query = "INSERT INTO nhatro (NT_ID, NT_TEN, NT_LOAITRO, NT_TP, NT_QH, NT_PX, NT_DIACHI, NT_VIDO, NT_KINHDO,
        NT_CHU, NT_SDT, NT_MOTA, NT_SONGUOI, NT_DIENTICH, NT_GIA, NT_NGAYDANG, NT_NGAYHETHAN)
            VALUES ('$NT_ID', '$NT_TEN', '$NT_LOAITRO', '$TP_ID', '$QH_ID', '$PHUONG_ID', '$NT_DIACHI', '$NT_VIDO', '$NT_KINHDO',
        '$NT_CHU', '$NT_SDT', '$NT_MOTA', '$NT_SONGUOI', '$NT_DIENTICH', '$NT_GIA', '$NT_NGAYDANG', '$NT_NGAYHETHAN')";
        header('Location: index.php?page=dsnt');

        $count = $db->exec($query);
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
                    <label class="control-label">Mã nhà trọ</label>
                    <div class="controls">
                        <input type="text" name="NT_ID" class="span6" />
                        <?php //if (!empty($error) && in_array('NT_ID', $error)) : ?>
                            <span class="errors">Mời nhập thông tin !</span>
                        <?php //endif; ?>
                    </div>
                </div> -->

                <div class="control-group">
                    <label class="control-label">Tên nhà trọ</label>
                    <div class="controls">
                        <input type="text" name="NT_TEN" class="span6" />
                        <?php if (!empty($error) && in_array('NT_TEN', $error)) : ?>
                            <span class="errors">Mời nhập thông tin !</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Các trường khác trong form -->
                <div class="control-group">
                    <label class="control-label">Loại nhà trọ</label>
                    <div class="controls">
                        <select name="NT_LOAITRO" class="span6">
                            <?php foreach ($loaitro_data as $loaitro) : ?>
                                <option value="<?php echo $loaitro['LT_ID']; ?>">
                                    <?php echo $loaitro['LT_TEN']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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


                <!-- Upload hình ảnh -->
                <!-- <div class="control-group">
                    <label class="control-label">Hình ảnh 1</label>
                    <div class="controls">
                        <input type="file" name="NTRO_HINHANH_1" class="span6" onchange="previewImage(this, 'image1_preview')">
                        <img id="image1_preview" src="#" alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; display: none;">
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Hình ảnh 2</label>
                    <div class="controls">
                        <input type="file" name="NTRO_HINHANH_2" class="span6" onchange="previewImage(this, 'image2_preview')">
                        <img id="image2_preview" src="#" alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; display: none;">
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Hình ảnh 3</label>
                    <div class="controls">
                        <input type="file" name="NTRO_HINHANH_3" class="span6" onchange="previewImage(this, 'image3_preview')">
                        <img id="image3_preview" src="#" alt="Hình ảnh demo" style="max-width: 200px; max-height: 200px; display: none;">
                    </div>
                </div> -->


                <div class="control-group">
                    <label class="control-label">Chủ nhà trọ</label>
                    <div class="controls">
                        <input type="text" name="NT_CHU" class="span6" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Số điện thoại</label>
                    <div class="controls">
                        <input type="text" name="NT_SDT" class="span6" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Mô tả</label>
                    <div class="controls">
                        <input type="text" name="NT_MOTA" class="span6" />
                    </div>
                </div>

               

               

                <div class="control-group">
                    <label class="control-label">Số người</label>
                    <div class="controls">
                        <textarea name="NT_SONGUOI" class="span6"></textarea>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Diện tích</label>
                    <div class="controls">
                        <input type="text" name="NT_DIENTICH" class="span6" />
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Giá thuê</label>
                    <div class="controls">
                        <input type="text" name="NT_GIA" class="span6" />
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Ngày đăng</label>
                    <div class="controls">
                        <input type="text" name="NT_NGAYDANG" class="span6" />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Ngày hết hạn</label>
                    <div class="controls">
                        <input type="text" name="NT_NGAYHETHAN" class="span6" />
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