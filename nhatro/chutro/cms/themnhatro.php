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
    $TP_ID = trim($_POST['TP_ID'] ?? '');
    $QH_ID = trim($_POST['QH_ID'] ?? '');
    $PHUONG_ID = trim($_POST['PHUONG_ID'] ?? '');
    $NT_DIACHI = trim($_POST['NT_DIACHI'] ?? '');
    $NT_VIDO = trim($_POST['NT_VIDO'] ?? '');
    $NT_KINHDO = trim($_POST['NT_KINHDO'] ?? '');
    $NT_CHU = trim($_POST['NT_CHU'] ?? '');
    $NT_NGAYDANG = trim($_POST['NT_NGAYDANG'] ?? '');

    // Nếu không có lỗi, thêm dữ liệu vào cơ sở dữ liệu
    if (empty($error)) {
    // Thêm dữ liệu vào cơ sở dữ liệu $NT_ID = trim($_POST['NT_ID'] ?? '');
    $query = "INSERT INTO nhatro (NT_ID, NT_TEN, NT_TP, NT_QH, NT_PX, NT_DIACHI, NT_VIDO, NT_KINHDO,
        NT_CHU, NT_MOTA, NT_NGAYDANG)
            VALUES ('$NT_ID', '$NT_TEN', '$TP_ID', '$QH_ID', '$PHUONG_ID', '$NT_DIACHI', '$NT_VIDO', '$NT_KINHDO',
        '$NT_CHU', '$NT_MOTA', '$NT_NGAYDANG')";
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

                <!-- Các trường khác trong form
                <div class="control-group">
                    <label class="control-label">Loại nhà trọ</label>
                    <div class="controls">
                        <select name="NT_LOAITRO" class="span6">
                            <?php //foreach ($loaitro_data as $loaitro) : ?>
                                <option value="<?php //echo $loaitro['LT_ID']; ?>">
                                    <?php //echo $loaitro['LT_TEN']; ?>
                                </option>
                            <?php //endforeach; ?>
                        </select>
                    </div>
                </div> -->

                <div class="control-group">
                    <label class="control-label">Thành phố</label>
                    <div class="controls">
                        <select name="TP_ID" class="span6">
                            <option value="0" selected>--Chọn Thành phố--</option>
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
                            <option value="0" selected>--Chọn Quận/Huyện--</option>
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
                            <option value="0" selected>--Chọn Phường/Xã--</option>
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
                        <input type="text" name="NT_DIACHI" class="span6" />
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Vĩ độ</label>
                    <div class="controls">
                        <input type="text" name="NT_VIDO" class="span6" />
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label">Kinh độ</label>
                    <div class="controls">
                        <input type="text" name="NT_KINHDO" class="span6" />
                    </div>
                </div>

                
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "phong_tro");
                    $tk_id = $_SESSION['TK_ID'];
                    $now = date("Y-m-d");
                    $sqlTk = "SELECT * FROM taikhoan JOIN chutro ON taikhoan.TK_USER = chutro.TK_USER
                     WHERE TK_ID = $tk_id";
                    $resultTk = mysqli_query($conn, $sqlTk); 
                    while ($rowTk = mysqli_fetch_assoc($resultTk)) 
                        $ct_id = $rowTk['CT_ID'];
                ?>

                <div class="control-group">
                    <label class="control-label">Mô tả</label>
                    <div class="controls">
                        <input type="hidden" name="NT_CHU" value="<?php echo $ct_id; ?>" />
                        <input type="text" name="NT_MOTA" class="span6" />
                        <input type="hidden" name="NT_NGAYDANG" value ="<?php echo $now; ?>" />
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