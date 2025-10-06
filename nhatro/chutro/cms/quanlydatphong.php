
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoadatphong&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Quản lý danh sách các địa điểm</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Đặt phòng ID 
                                            </th>
                                            <th>
                                                Khách hàng
                                            </th>
                                            <th>
                                                Phòng ID
                                            </th>
                                            <th>
                                                Giá tiền
                                            </th>
                                            <th>
                                                Thời điểm
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $tk_user = $_SESSION['TK_USER'];
                                        $query = "  select datphong.* from datphong
                                                        join phong on datphong.P_ID = phong.P_ID
                                                        join nhatro on phong.P_NT = nhatro.NT_ID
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
                                                    
                                                   
                                                    . "<td>"
                                                    . "<a href='index.php?page=duyetdatphong&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/check.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Đặt phòng ID 
                                            </th>
                                            <th>
                                                Khách hàng
                                            </th>
                                            <th>
                                                Phòng ID
                                            </th>
                                            <th>
                                                Giá tiền
                                            </th>
                                            <th>
                                                Thời điểm
                                            </th>
                                        </tr>                            
                                    </tfoot>
                                    </table>
                                    <!-- <a href='index.php?page=themdatphong'><button type='submit' class='btn-inverse'>Thêm mới</button></a> -->
                 </div>

            </div> 
         </div>
     </div>

  