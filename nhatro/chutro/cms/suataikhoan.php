<?php
        
        $id=$_REQUEST['id'];
       // Lấy dữ liệu cũ
        $q= "select * from taikhoan where TK_ID=$id";
        $rows = $db->query($q);
        $r=$rows->fetch();
        
        
    if($_SERVER["REQUEST_METHOD"]=='POST')
    {
        //Validate du lieu
        $error = array(); //Khoi tao mang loi rong
          
            // 
            if(empty($_POST['TK_ID']))
            {
                $error[]='TK_ID';
            }
            else
            {
                $TK_ID=$_POST['TK_ID']; 
            }
            // 
            if(empty($_POST['TK_USER']))
            {
                $error[]='TK_USER';
            }
            else
            {
                $TK_USER=$_POST['TK_USER']; 
            }
            // 
             if(empty($_POST['TK_PASS']))
            {
                $error[]='TK_PASS';
            }
            else
            {
                $TK_PASS=$_POST['TK_PASS'];
            }
            // 
            if(empty($_POST['QUYEN_ID']))
            {
                $error[]='QUYEN_ID';
            }
            else
            {
                $QUYEN_ID=$_POST['QUYEN_ID'];
            }
            
            

            if (empty($error))
            {
                //Lay du lieu tu form        
                // Tắt ràng buộc khóa ngoại
                $db->exec('SET FOREIGN_KEY_CHECKS=0');
        
                $query = "UPDATE taikhoan SET TK_USER='$TK_USER', TK_PASS='$TK_PASS', QUYEN_ID='$QUYEN_ID' WHERE TK_ID='$id'";
        
                //Thuc thi cau truy van
                $count=$db->exec($query);
        
                $db->exec('SET FOREIGN_KEY_CHECKS=1');
                if($count>0){
                    header("location:index.php?page=dstk");
                }
            }
    }
?>
             <div class="span9">
                 <div class="content">
                   <div class="module">
                      <div class="module-head">
                        <h3> Cập Nhật Tài Khoản</h3>
                      </div>
                       <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                           
                            <div class="control-group">
                               <label class="control-label">ID Tài Khoản</label>
                                <div class="controls">
                                    <input type="text" name="TK_ID" class="span6" value="<?php if(isset($r)) echo $r['TK_ID']; ?>" readonly/>
                                        <span class="errors">
                                            <?php
                                                if(!empty($error) && in_array('TK_ID', $error))
                                                {
                                                    echo "Mời nhập thông tin !";
                                                }
                                            ?>
                                         </span>
                                    </div>
                            </div>   
                           
                           <div class="control-group">
                                <label class="control-label">Tên tài khoản</label>
                                    <div class="controls">
                                        <input type="text" name="TK_USER" class="span6" value="<?php if(isset($r)) echo $r['TK_USER']; ?>"/>
                                        <span class="errors">
                                            <?php
                                                if(!empty($error) && in_array('TK_USER', $error))
                                                {
                                                    echo "Mời nhập thông tin !";
                                                }
                                            ?>
                                         </span>
                                    </div>
                            </div> 
                           
                      

                           <div class="control-group">
                            <label class="control-label">Mật Khẩu Tài Khoản</label>
                              <div class="controls">
                            <input type="text" name="TK_PASS" class="span6" value="<?php if(isset($r)) echo $r['TK_PASS']; ?>"/>
                                        <span class="errors">
                                            <?php
                                                if(!empty($error) && in_array('TK_PASS', $error))
                                                {
                                                    echo "Mời nhập thông tin !";
                                                }
                                            ?>
                                         </span>
                                    </div>
                            </div> 
                           
                            <div class="control-group">
                            <label class="control-label">Quyền Tài Khoản</label>
                              <div class="controls">
                            <input type="text" name="QUYEN_ID" class="span6" value="<?php if(isset($r)) echo $r['QUYEN_ID']; ?>"/>
                                        <span class="errors">
                                            <?php
                                                if(!empty($error) && in_array('QUYEN_ID', $error))
                                                {
                                                    echo "Mời nhập thông tin !";
                                                }
                                            ?>
                                         </span>
                                    </div>
                            </div>
                     
                           
      
                           <div class="control-group">
                                <div class="controls">
                                    <button type="submit" class="btn-inverse">Cập nhật</button>      
                                </div>
                            </div>
                       </form>
                    </div> 
            </div>
         </div>
                                            