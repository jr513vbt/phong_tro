<?php
// Include thư viện
// require('../../lib/dompdf/autoload.inc.php');
require ('../../lib/dompdf/vendor/autoload.php');

// Kết nối cơ sở dữ liệu
$mysqli = new mysqli("localhost", "root", "", "phong_tro");
// $id = 2;
if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}
if (isset($_GET['id_ldp'])) {
    $id = $_GET['id_ldp'];
}
// Truy vấn dữ liệu từ bảng lichdatphong
$query = "  SELECT * FROM lichdatphong 
                JOIN khachhang ON lichdatphong.KH_ID = khachhang.KH_ID
                JOIN phong ON lichdatphong.P_ID = phong.P_ID
                JOIN nhatro ON phong.P_NT = nhatro.NT_ID
                JOIN chutro ON nhatro.NT_CHU = chutro.CT_ID
                JOIN tinh_tp ON nhatro.NT_TP = tinh_tp.TP_ID
                JOIN quanhuyen ON nhatro.NT_QH = quanhuyen.QH_ID
                JOIN phuong_xa ON nhatro.NT_PX = phuong_xa.PX_ID
            WHERE LDP_ID = '{$id}' ";
            
$result = $mysqli->query($query);
if (!$result) {
    die("Truy vấn thất bại: " . $mysqli->error);
}

if ($result->num_rows == 0) {
    die("Không tìm thấy dữ liệu với ID: " . $id);
}
$data = $result->fetch_assoc();

// Đóng kết nối cơ sở dữ liệu
$mysqli->close();

use Dompdf\Dompdf;
use Dompdf\Options;

$html = "
    <h1 style='text-align: center;'>Thông Tin Lịch Đặt Phòng</h1>
    <table border='1' style='width: 100%; border-collapse: collapse;'>
        <tr>
            <th style='padding: 8px; text-align: left;'>Mã Lịch Đặt Phòng</th>
            <td style='padding: 8px;'>'{$data['LDP_ID']}'</td>
        </tr>
        <tr>
            <th style='padding: 8px; text-align: left;'>Mã Khách Hàng</th>
            <td style='padding: 8px;'>'{$data['KH_ID']}'</td>
        </tr>
        <tr>
            <th style='padding: 8px; text-align: left;'>Mã Phòng</th>
            <td style='padding: 8px;'>'{$data['P_ID']}'</td>
        </tr>
        <tr>
            <th style='padding: 8px; text-align: left;'>Số Điện Thoại</th>
            <td style='padding: 8px;'>'{$data['LDP_GIA']}'</td>
        </tr>
        <tr>
            <th style='padding: 8px; text-align: left;'>Ngày Đặt</th>
            <td style='padding: 8px;'>'{$data['LDP_BATDAU']}'</td>
        </tr>
        <tr>
            <th style='padding: 8px; text-align: left;'>Ngày Trả</th>
            <td style='padding: 8px;'>'{$data['LDP_KETTHUC']}'</td>
        </tr>
    </table>
";
$content = "
    <h2 style='text-align: center;'>Thông Tin Lịch Đặt Phòng</h2>
    <p>Mã lịch đặt phòng: {$data['LDP_ID']}</p>
    <p>Mã khách hàng: {$data['KH_ID']}</p>
    <p>Mã phòng: {$data['P_ID']}</p>
    <p>Giá tiền: {$data['LDP_GIA']} vnđ</p>
    <p>Ngày bắt đầu: {$data['LDP_BATDAU']}</p>

    <h3 style='text-align: center;'>Thông Tin Khách Hàng</h3>
    <p>Họ & tên: {$data['KH_HO']} {$data['KH_TEN']}</p>
    <p>Ngày sinh: {$data['KH_NGAYSINH']}</p>
    <p>Địa chỉ: {$data['KH_DIACHI']}</p>
    <p>Số điện thoại: {$data['KH_SDT']}</p>
    <p>Email: {$data['KH_EMAIL']}</p>
    <p>Giới tính: {$data['KH_GIOITINH']}</p>
    
    <h3 style='text-align: center;'>Thông Tin Phòng Trọ</h3>
    <p>Phòng tên: {$data['P_TEN']}</p>
    <p>Mã nhà trọ: {$data['P_NT']}</p>
    <p>Nhà trọ tên: {$data['NT_TEN']}</p>
    <p>Địa chỉ: {$data['TP_TEN']}, {$data['QH_TEN']}, {$data['PX_TEN']}, {$data['NT_DIACHI']}</p>
    <p>Mã chủ trọ: {$data['NT_CHU']}</p>
    <p>Chủ trọ họ & tên: {$data['CT_HO']} {$data['CT_TEN']}</p>
    <p>Liên hệ: {$data['CT_SDT']}</p>
";


// Khởi tạo Dompdf
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

//Tạo file PDF
// $dompdf->loadHtml($html);
$dompdf->loadHtml($content);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("LichDatPhong_'{$id}'.pdf", ["Attachment" => 0]);


?>