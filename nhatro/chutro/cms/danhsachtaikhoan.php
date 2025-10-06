
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa tài khoản này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoataikhoan&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Quản lý danh sách tài khoản</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                ID Tài Khoản
                                            </th>
                                            <th>
                                               Tên Tài Khoản
                                            </th>
                                            <th>
                                                Mật Khẩu Tài Khoản
                                            </th>
                                            <th>
                                                Quyền Tài Khoản
                                            </th>
                                            
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $query = "select * from taikhoan";
                  
                                        $rows=$db->query($query);
                                        foreach($rows as $r) 
                                        {                
                                            echo "<tr>"
                                                    . "<td>$r[0]</td>"
                                                    . "<td>$r[1]</td>"
                                                    . "<td>$r[2]</td>"
                                                    . "<td>$r[3]</td>"
                                                     . "<td>"
                                                    . "<a href='index.php?page=suataikhoan&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                ID Tài Khoản
                                            </th>
                                            <th>
                                               Tên Tài Khoản
                                            </th>
                                            <th>
                                                Mật Khẩu Tài Khoản
                                            </th>
                                            <th>
                                                Quyền Tài Khoản
                                            </th>
                                        </tr>
                                    </tfoot>
                                    </table>
                                    </table>
                                    <a href='index.php?page=themtaikhoan'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                 </div>

            </div> 
         </div>
     </div>

  