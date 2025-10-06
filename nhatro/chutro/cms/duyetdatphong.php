<?php
include 'includes/connect.php';
$conn = mysqli_connect("localhost", "root", "", "phong_tro");

// Kiểm tra xem có yêu cầu xóa không
if (isset($_GET['id'])) {
    // Lấy ID cần xóa
    $id = $_GET['id'];
    $now = date("Y-m-d");

    // $dp_id = $_GET['id'];
    $sqlDp = "SELECT * FROM datphong WHERE DP_ID = $id";
    $resultDp = mysqli_query($conn, $sqlDp); 

    while ($rowDp = mysqli_fetch_assoc($resultDp)){
        $kh_id = $rowDp['KH_ID'];
        $p_id = $rowDp['P_ID'];
        $dp_gia = $rowDp['DP_GIA'];
    }

    $addLdp = mysqli_query( $conn,
    "   INSERT INTO lichdatphong (
            LDP_ID,
            KH_ID,
            P_ID,
            LDP_GIA,
            LDP_BATDAU,
            LDP_KETTHUC
        )
        VALUE (
            'NULL',
            '{$kh_id}',
            '{$p_id}',
            '{$dp_gia}',
            '{$now}',
            'NULL'
        ) ");

        
    $tk_id = $_SESSION['TK_ID'];
    $now = date("Y-m-d");
    $action = "rentRoom";
    $note = "KH:".$kh_id.", P_ID:".$p_id;
    $sqlLogs = mysqli_query($conn, 
    "   INSERT INTO logs (
                LOGS_ID,
                TK_ID,
                LOGS_ACTION,
                LOGS_NOTE,
                LOGS_TIME
            )
            VALUE (
                'NULL',
                '{$tk_id}',
                '{$action}',
                '{$note}',
                '{$now}'
            ) ");

    $deleteDp = mysqli_query( $conn,
    "DELETE FROM datphong WHERE DP_ID = '{$id}'; ");

    $upStatus = mysqli_query( $conn,
        "UPDATE phong 
                SET P_TT = 3 WHERE P_ID = '{$p_id}';
        ");

    if ($addLdp && $deleteDp && $upStatus && $sqlLogs) {
        header('Location: index.php?page=qldp');
    }
    else
        echo "Có lỗi xảy ra trong quá trình. <a href='index.php?page=qldp'>Thử lại?</a>";

    // Chuyển hướng người dùng sau khi xóa thành công
    header("location:index.php?page=qldp");
    exit(); // Đảm bảo không có mã HTML hoặc mã PHP khác được thực thi sau chuyển hướng
}
?>
