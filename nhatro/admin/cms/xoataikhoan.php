<?php
include 'includes/connect.php';

$id = $_REQUEST['id'];

// Truy vấn DELETE chỉ từ bảng taikhoan
$q = "DELETE FROM taikhoan WHERE TK_ID = $id";

// Thực hiện truy vấn
$d = $db->exec($q);

// Kiểm tra xem có dòng nào đã bị xóa không
if ($d > 0) {
    header("location:index.php?page=dstk");
}
?>
