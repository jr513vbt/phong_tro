
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa khách hàng này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoakhachhang&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Quản lý danh sách Khách Hàng</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Mã Khách Hàng
                                            </th>
                                            <th>
                                                Tên tài khoản
                                            </th>
                                            <th>
                                                Họ khách hàng
                                            </th>
                                            <th>
                                                Tên khách hàng
                                            </th>
                                            <th>
                                                Ngày sinh
                                            </th>
                                            <th>
                                                Địa chỉ
                                            </th>
                                            <th>
                                                Số điện thoại
                                            </th>
                                            <th>
                                                Địa chỉ email
                                            </th>
                                            <th>
                                                Giới tính
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $tk_user = $_SESSION['TK_USER'];
                                        $query = "select * from khachhang where TK_USER = '{$tk_user}'";
                  
                                        $rows=$db->query($query);
                                        foreach($rows as $r) 
                                        {                
                                            echo "<tr>"
                                                    . "<td>$r[0]</td>"
                                                    . "<td>$r[1]</td>"
                                                    . "<td>$r[2]</td>"
                                                    . "<td>$r[3]</td>"
                                                    . "<td>$r[4]</td>"
                                                    . "<td>$r[5]</td>"
                                                    . "<td>$r[6]</td>"
                                                    . "<td>$r[7]</td>"
                                                    . "<td>$r[8]</td>"
                                                    
                                                   
                                                    . "<td>"
                                                    . "<a href='index.php?page=suakhachhang&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    // ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    // . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Mã Khách Hàng
                                            </th>
                                            <th>
                                                Tên tài khoản
                                            </th>
                                            <th>
                                                Họ khách hàng
                                            </th>
                                            <th>
                                                Tên khách hàng
                                            </th>
                                            <th>
                                                Ngày sinh
                                            </th>
                                            <th>
                                                Địa chỉ
                                            </th>
                                            <th>
                                                Số điện thoại
                                            </th>
                                            <th>
                                                Địa chỉ email
                                            </th>
                                            <th>
                                                Giới tính
                                            </th>
                                        </tr>
                            
                                    </tfoot>
                                    </table>
                                    <!-- <a href='index.php?page=themkhachhang'><button type='submit' class='btn-inverse'>Thêm mới</button></a> -->
                 </div>

            </div> 
         </div>
     </div>

  