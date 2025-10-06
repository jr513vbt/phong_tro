<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'phong_tro';

//Kiểm tra tham số type
if (!isset($_GET['type'])) {
    if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
        die(json_encode(['error' => 'Missing type parameter']));
    }
    return; // Dừng thực thi nếu bị include
}

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}
include 'fetch_functions.php';

header('Content-Type: application/json');
$type = $_GET['type'];

// Tạo truy vấn SQL dựa trên type
switch ($type) {
    case 'city':
        $sql = "SELECT TP_ID, TP_TEN FROM tinh_tp";
        break;
    case 'district':
        if (!isset($_GET['city_id'])) {
            die(json_encode(['error' => 'Missing city_id parameter']));
        }
        $city_id = intval($_GET['city_id']);
        $sql = "SELECT QH_ID, QH_TEN FROM quanhuyen WHERE TP_ID = $city_id";
        break;
    case 'ward':
        if (!isset($_GET['district_id'])) {
            die(json_encode(['error' => 'Missing district_id parameter']));
        }
        $district_id = intval($_GET['district_id']);
        $sql = "SELECT PX_ID, PX_TEN FROM phuong_xa WHERE QH_ID = $district_id";
        break;
    default:
        die(json_encode(['error' => 'Invalid type parameter']));
}

// Thực hiện truy vấn
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([]);
}

// $conn->close();
?>
