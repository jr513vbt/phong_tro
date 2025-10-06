
<?php
            if($_SERVER["REQUEST_METHOD"]=="POST")
            {
                $error = array(); //Khoi tao mang loi rong
                
                

                if(empty($_POST['TK_USER']))
                {
                    $error[]='TK_USER';
                }
                else
                {
                    $TK_USER=$_POST['TK_USER']; 
                }

                if(empty($_POST['TK_PASS']))
                {
                    $error[]='TK_PASS';
                }
                else
                {
                    $TK_PASS=$_POST['TK_PASS'];
                }

                // if(empty($_POST['QUYEN_ID']))
                // {
                //     $QUYEN_ID='3';
                // }
                
   
                 
                if (empty($error))
                {                      
                    $query = "insert into taikhoan(TK_USER, TK_PASS, QUYEN_ID) values('$TK_USER', '$TK_PASS', '3')";
                    $count=$db->exec($query);
                  
                }
            }
        ?>
                 <div class="span9">
                     <div class="content">
                       <div class="module">
                          <div class="module-head">
                            <h3>Thêm mới tài khoản</h3>
                          </div>
                           <form action="" method="post" enctype="multipart/form-data" class="form-horizontal row-fluid">
                               
                                 
                               
                               
                               
                               <div class="control-group">
                                <label class="control-label">Tên Tài Khoản</label>
                                  <div class="controls">
                                <input type="text" name="TK_USER" class="span6"/>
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
                                <label class="control-label">Mật Khẩu</label>
                                  <div class="controls">
                                <input type="text" name="TK_PASS" class="span6"/>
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
                                    <div class="controls">
                                        <button type="submit" class="btn-inverse">Thêm mới</button>      
                                    </div>
                               </div>
                              </div> 
                               
                           </form>
                        
                </div>
             </div>
 