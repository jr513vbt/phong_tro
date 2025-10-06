<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "phong_tro";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// $sqlHouse = "SELECT n.NT_TEN, n.NT_MOTA, k.KC_VIDO, k.KC_KINHDO FROM nhatro n, khoangcach k WHERE n.NT_ID = k.KC_NT";
$sqlHouse = "SELECT NT_TEN, NT_MOTA, NT_VIDO, NT_KINHDO FROM nhatro WHERE 1";   
$resultHouse = $conn->query($sqlHouse);
$nhatro = [];
if ($resultHouse->num_rows > 0) {
    while ($rowHouse = $resultHouse->fetch_assoc()) {
        $nhatro[] = $rowHouse;
    }
}

$sql2 = "SELECT * FROM diadiem WHERE DD_LOAI = 'school' ";
$result2 = $conn->query($sql2);
$diadiem2 = [];
if ($result2->num_rows > 0) {
    while ($row2 = $result2->fetch_assoc()) {
        $diadiem2[] = $row2;
    }
}

$sql3 = "SELECT * FROM diadiem WHERE DD_LOAI = 'hospital' ";
$result3 = $conn->query($sql3);
$diadiem3 = [];
if ($result3->num_rows > 0) {
    while ($row3 = $result3->fetch_assoc()) {
        $diadiem3[] = $row3;
    }
}

$sql4 = "SELECT * FROM diadiem WHERE DD_LOAI = 'market' ";
$result4 = $conn->query($sql4);
$diadiem4 = [];
if ($result4->num_rows > 0) {
    while ($row4 = $result4->fetch_assoc()) {
        $diadiem4[] = $row4;
    }
}

$conn->close();
?>

  <!-- <iframe
            width="850"
            height="250"
            frameborder="0" style="border:0"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCF3okkKvFanT7BOG3H2dlYIZC0O-svZaY
                &q=Dai+Hoc+Can+Tho+University,Ninh+Kieu"
            allowfullscreen>
        </iframe> -->
        
        <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo trim(file_get_contents('../key.txt')); ?>"></script>
    <style>
        #map {
            height: 350px;
            width: 90%;
            margin: 0 auto;
            display: block;
        }
    </style>

<h4 style="margin: 0 auto; display: block;">Bản đồ Nhà Trọ</h4>
    <div id="map"></div>

    <script>
        let map;
        let markers = [];
        let markers2 = [];
        let markers3 = [];
        let markers4 = [];

        function initMap() {
            // Khởi tạo bản đồ
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 14,
                center: { lat: <?php echo $vd?>, lng: <?php echo $kd?>},
            });

            // Dữ liệu nhà trọ từ PHP
            const nhatro = <?php echo json_encode($nhatro); ?>;
            nhatro.forEach(nhatro => {
                const marker = createMarker(nhatro);
                markers.push(marker);
            });        
            google.maps.event.addListener(map, 'zoom_changed', function() {
                const zoomLevel = map.getZoom();
                updateMarkersIcon(zoomLevel);
            });
            
            // Dữ liệu địa điểm từ PHP
            const diadiem2 = <?php echo json_encode($diadiem2); ?>;
            diadiem2.forEach(diadiem2 => {
                const marker2 = createMarker2(diadiem2);
                markers2.push(marker2);
            });        
            google.maps.event.addListener(map, 'zoom_changed', function() {
                const zoomLevel = map.getZoom();
                updateMarkersIcon2(zoomLevel);
            });
            
            // Dữ liệu địa điểm từ PHP
            const diadiem3 = <?php echo json_encode($diadiem3); ?>;
            diadiem3.forEach(diadiem3 => {
                const marker3 = createMarker3(diadiem3);
                markers3.push(marker3);
            });        
            google.maps.event.addListener(map, 'zoom_changed', function() {
                const zoomLevel = map.getZoom();
                updateMarkersIcon3(zoomLevel);
            });

            // Dữ liệu địa điểm từ PHP
            const diadiem4 = <?php echo json_encode($diadiem4); ?>;
            diadiem4.forEach(diadiem4 => {
                const marker4 = createMarker4(diadiem4);
                markers4.push(marker4);
            });        
            google.maps.event.addListener(map, 'zoom_changed', function() {
                const zoomLevel = map.getZoom();
                updateMarkersIcon4(zoomLevel);
            });
        }

        // Hàm tạo marker
        function createMarker(nhatro) {
            const marker = new google.maps.Marker({
                position: { lat: parseFloat(nhatro.NT_VIDO), lng: parseFloat(nhatro.NT_KINHDO) },
                map: map,
                title: nhatro.NT_TEN,
                icon: getIconByZoom(map.getZoom())
            });

            const infoWindow = new google.maps.InfoWindow({
                content: `<h3>${nhatro.NT_TEN}</h3><p>${nhatro.NT_MOTA}</p>`
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });

            return marker;
        }

        function getIconByZoom(zoom) {
            let size;
            if (zoom >= 15) {
                size = new google.maps.Size(50, 50);
            } else if (zoom >= 12) {
                size = new google.maps.Size(40, 40); 
            } else {
                size = new google.maps.Size(30, 30);
            }
            return {
                url: '../img/Removebg-pngtree.png',
                scaledSize: size
            };
        }
        // Hàm cập nhật tất cả icon của marker khi zoom thay đổi
        function updateMarkersIcon1(zoomLevel) {
            markers1.forEach(marker1 => {
                marker1.setIcon(getIconByZoom(zoomLevel));
            });
        }


         // Hàm tạo marker2
         function createMarker2(diadiem2) { /////////
            const marker2 = new google.maps.Marker({ /////
                position: { lat: parseFloat(diadiem2.DD_VIDO), lng: parseFloat(diadiem2.DD_KINHDO) },
                map: map,
                title: diadiem2.DD_TEN,
                icon: getIconByZoom2(map.getZoom()) ///////////////
            });

            const infoWindow = new google.maps.InfoWindow({
                content: `<h3>${diadiem2.DD_TEN}</h3>
                    <img style="width: 200px; height: 100px;"
                      src="../${diadiem2.DD_ANH}">
                `
            });

            marker2.addListener('click', () => { ////
                infoWindow.open(map, marker2); ////
            });

            return marker2; ////
        }

        function getIconByZoom2(zoom) { //////////
            let size;
            if (zoom >= 15) {
                size = new google.maps.Size(50, 50);
            } else if (zoom >= 12) {
                size = new google.maps.Size(40, 40); 
            } else {
                size = new google.maps.Size(30, 30);
            }
            return {
                url: '../img/school.png', /////
                scaledSize: size
            };
        }
        // Hàm cập nhật tất cả icon của marker2 khi zoom thay đổi
        function updateMarkersIcon2(zoomLevel) { //////////
            markers2.forEach(marker2 => { /////
                marker2.setIcon(getIconByZoom2(zoomLevel)); /////
            });
        }

        // Hàm tạo marker3
        function createMarker3(diadiem3) { /////////
            const marker3 = new google.maps.Marker({ /////
                position: { lat: parseFloat(diadiem3.DD_VIDO), lng: parseFloat(diadiem3.DD_KINHDO) },
                map: map,
                title: diadiem3.DD_TEN,
                icon: getIconByZoom3(map.getZoom()) ///////////////
            });
            
            const infoWindow = new google.maps.InfoWindow({
                content: `<h3>${diadiem3.DD_TEN}</h3>
                    <img style="width: 200px; height: 100px;"
                      src="../${diadiem3.DD_ANH}">
                `
            });

            marker3.addListener('click', () => { ////
                infoWindow.open(map, marker3); ////
            });

            return marker3; ////
        }

        function getIconByZoom3(zoom) { //////////
            let size;
            if (zoom >= 15) {
                size = new google.maps.Size(50, 50);
            } else if (zoom >= 12) {
                size = new google.maps.Size(40, 40); 
            } else {
                size = new google.maps.Size(30, 30);
            }
            return {
                url: '../img/hospital.png', /////
                scaledSize: size
            };
        }
        // Hàm cập nhật tất cả icon của marker3 khi zoom thay đổi
        function updateMarkersIcon3(zoomLevel) { //////////
            markers3.forEach(marker3 => { /////
                marker3.setIcon(getIconByZoom3(zoomLevel)); /////
            });
        }
        
        // Hàm tạo marker4
        function createMarker4(diadiem4) { /////////
            const marker4 = new google.maps.Marker({ /////
                position: { lat: parseFloat(diadiem4.DD_VIDO), lng: parseFloat(diadiem4.DD_KINHDO) },
                map: map,
                title: diadiem4.DD_TEN,
                icon: getIconByZoom4(map.getZoom()) ///////////////
            });
            
            const infoWindow = new google.maps.InfoWindow({
                content: `<h3>${diadiem4.DD_TEN}</h3>
                    <img style="width: 200px; height: 100px;"
                        src="../${diadiem4.DD_ANH}">
                    `
            });

            marker4.addListener('click', () => { ////
                infoWindow.open(map, marker4); ////
            });

            return marker4; ////
        }

        function getIconByZoom4(zoom) { //////////
            let size;
            if (zoom >= 15) {
                size = new google.maps.Size(50, 50);
            } else if (zoom >= 12) {
                size = new google.maps.Size(40, 40); 
            } else {
                size = new google.maps.Size(30, 30);
            }
            return {
                url: '../img/market.png', /////
                scaledSize: size
            };
        }
        // Hàm cập nhật tất cả icon của marker4 khi zoom thay đổi
        function updateMarkersIcon4(zoomLevel) { //////////
            markers4.forEach(marker4 => { /////
                marker4.setIcon(getIconByZoom4(zoomLevel)); /////
            });
        }
    


        window.onload = initMap;
    </script>
    <br> <br>
