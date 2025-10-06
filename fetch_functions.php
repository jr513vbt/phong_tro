<?php
function getCities($conn) {
    $sql = "SELECT TP_ID, TP_TEN FROM tinh_tp";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function getDistricts($conn, $city_id) {
    $sql = "SELECT QH_ID, QH_TEN FROM quanhuyen WHERE TP_ID = " . intval($city_id);
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function getWards($conn, $district_id) {
    $sql = "SELECT PX_ID, PX_TEN FROM phuong_xa WHERE QH_ID = " . intval($district_id);
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}
?>