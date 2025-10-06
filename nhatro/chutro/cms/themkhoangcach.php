<?php
include 'includes/connect.php';

$query_nhatro = "SELECT * FROM nhatro";
$nhatro_result = $db->query($query_nhatro);
$nhatro_data = $nhatro_result->fetchAll(PDO::FETCH_ASSOC);

$query_diadiem = "SELECT * FROM diadiem";
$diadiem_result = $db->query($query_diadiem);
$diadiem_data = $diadiem_result->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = array();

    if (empty($_POST['KC_ID'])) {
        // $error[] = 'KC_ID';
        $KC_ID = "null";
    } else {
        $KC_ID = $_POST['KC_ID'];
    }
    if (empty($_POST['KC_NT'])) {
        $error[] = 'KC_NT';
    } else {
        $KC_NT = $_POST['KC_NT'];
    }
    if (empty($_POST['KC_DD'])) {
        $error[] = 'KC_DD';
    } else {
        $KC_DD = $_POST['KC_DD'];
    }

    if (empty($_POST['KC_KC'])) {
        $error[] = 'KC_KC';
    } else {
        $KC_KC = $_POST['KC_KC'];
    }

    if (empty($error)) {
        // Sử dụng null nếu KC_ID không được cung cấp
        $KC_ID = isset($_POST['KC_ID']) ? $_POST['KC_ID'] : null;

        // Prepare the SQL statement to insert data
        if($KC_ID == "null"){
            $db->exec('SET FOREIGN_KEY_CHECKS=0');
            $query = "INSERT INTO khoangcach( KC_NT, KC_DD, KC_KC) 
                  VALUES(:KC_NT, :KC_DD, :KC_KC)";
            
            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':KC_NT' => $KC_NT,
                ':KC_DD' => $KC_DD,
                ':KC_KC' => $KC_KC
            );
            
            $count = $statement->execute($params);
            $db->exec('SET FOREIGN_KEY_CHECKS=1');
            if ($count) {
                header("location:?page=qlkc");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm mới.";
            }
        }
        else {
            $db->exec('SET FOREIGN_KEY_CHECKS=0');
            $query = "INSERT INTO khoangcach(KC_ID, KC_NT, KC_DD, KC_KC) 
                  VALUES(:KC_ID, :KC_NT, :KC_DD, :KC_KC)";

            // Prepare and execute the statement
            $statement = $db->prepare($query);
            $params = array(
                ':KC_ID' => $KC_ID,
                ':KC_NT' => $KC_NT,
                ':KC_DD' => $KC_DD,
                ':KC_KC' => $KC_KC
            );
            
            $count = $statement->execute($params);
            $db->exec('SET FOREIGN_KEY_CHECKS=1');
            if ($count) {
                header("location:?page=qlkc");
                exit(); // Dừng chương trình ngay sau khi chuyển hướng
            } else {
                echo "Có lỗi xảy ra khi thêm mới.";
            }
        }        
        
    }
}
?>

<div class="span9">
    <div class="content">
        <div class="module">
            <div class="module-head">
                <h3>Thêm mới khoảng cách</h3>
            </div>
            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                <!-- <div class="control-group">
                    <label class="control-label">Mã khoảng cách</label>
                    <div class="controls">
                        <input type="text" name="KC_ID" class="span6" />
                        <span class="errors">
                            <?php
                            // if (!empty($error) && in_array('KC_ID', $error)) {
                            //     echo "Mời nhập thông tin!";
                            // }
                            ?>
                        </span>
                    </div>
                </div>  -->
                <div class="control-group">
                    <label class="control-label">Nhà trọ</label>
                    <div class="controls">
                        <select name="KC_NT" class="span6">
                            <?php foreach ($nhatro_data as $nhatro) : ?>
                                <option value="<?php echo $nhatro['NT_ID']; ?>"><?php echo $nhatro['NT_TEN']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div> 
                <div class="control-group">
                    <label class="control-label">Địa điểm</label>
                    <div class="controls">
                        <select name="KC_DD" class="span6">
                            <?php foreach ($diadiem_data as $diadiem) : ?>
                                <option value="<?php echo $diadiem['DD_ID']; ?>"><?php echo $diadiem['DD_TEN']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('DD_LOAI', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Khoảng cách (km)</label>
                    <div class="controls">
                        <input type="text" name="KC_KC" class="span6"/>
                        <span class="errors">
                            <?php
                            if (!empty($error) && in_array('KC_KC', $error)) {
                                echo "Mời nhập thông tin!";
                            }
                            ?>
                        </span>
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
