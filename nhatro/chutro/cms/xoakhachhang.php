<?php
include 'includes/connect.php';

// Kiểm tra xem có yêu cầu xóa không
if (isset($_GET['id'])) {
    // Lấy ID cần xóa
    $id = $_GET['id'];

    // Xây dựng truy vấn để xóa dữ liệu từ bảng "nha_tro"
    $query = "DELETE FROM khachhang WHERE KH_ID = :id";
    
    // Chuẩn bị và thực thi truy vấn
    $statement = $db->prepare($query);
    $statement->execute(array(':id' => $id));

    // Chuyển hướng người dùng sau khi xóa thành công
    header("location:index.php?page=dskh");
    exit(); // Đảm bảo không có mã HTML hoặc mã PHP khác được thực thi sau chuyển hướng
}
?>
