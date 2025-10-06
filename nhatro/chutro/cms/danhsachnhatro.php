<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa trọ này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoatro&id="+id;
                }    
            }
    </script>
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Danh sách nhà trọ</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Nhà trọ ID
                                            </th>
                                            <th>
                                                Nhà trọ tên
                                             </th>
                                            <th>
                                               TP ID
                                            </th>
                                            <th>
                                               QH ID
                                            </th>
                                            <th>
                                                PX ID
                                            </th>
                                            <th>
                                                Địa chỉ
                                            </th>                                            
                                            <th>
                                                Vĩ độ
                                            </th>
                                            <th>
                                                Kinh độ
                                            </th>
                                            <th>
                                                Chủ trọ
                                            </th>
                                            <th>
                                               Mô tả 
                                            </th>
                                            <th>
                                               Ngày đăng
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $tk_user = $_SESSION['TK_USER'];
                                        $query = "  select nhatro.* from nhatro
                                                        join chutro on nhatro.NT_CHU = chutro.CT_ID
                                                    where chutro.TK_USER = '{$tk_user}'
                                        ";
                  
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
                                                    . "<td>$r[9]</td>"
                                                    . "<td>$r[10]</td>"

                                                    . "<td>"
                                                    . "<a href='index.php?page=suatro&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                    <tr>
                                            <th>
                                                Nhà trọ ID
                                            </th>
                                            <th>
                                                Nhà trọ tên
                                             </th> 
                                            <th>
                                               TP ID
                                            </th>
                                            <th>
                                               QH ID
                                            </th>
                                            <th>
                                                PX ID
                                            </th>
                                            <th>
                                                Địa chỉ
                                            </th>                                            
                                            <th>
                                                Vĩ độ
                                            </th>
                                            <th>
                                                Kinh độ
                                            </th>
                                            <th>
                                                Chủ trọ
                                            </th>
                                            <th>
                                               Mô tả 
                                            </th>
                                            <th>
                                               Ngày đăng
                                            </th>
                                        </tr>
                                    </tfoot>
                                    </table>
                                    <a href='index.php?page=themtro'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                 </div>

            </div> 
         </div>
     </div>

  