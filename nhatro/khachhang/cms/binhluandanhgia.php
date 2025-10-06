
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoabldg&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Quản lý danh sách bình luận đánh giá</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Bình luận ID
                                            </th>
                                            <th>
                                                Nhà trọ ID
                                            </th>
                                            <th>
                                                Tài khoản
                                            </th>
                                            <th>
                                                Nội dung
                                            </th>
                                            <th>
                                                Đánh giá
                                            </th>
                                            <th>
                                                Thời gian
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php   
                                        $tk_id = $_SESSION['TK_ID'];
                                        $query = "select * from binhluan where BL_TK = '{$tk_id}'";
                  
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
                                                    
                                                   
                                                    // . "<td>"
                                                    // . "<a href='index.php?page=suabldg&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    // ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    // . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Bình luận ID
                                            </th>
                                            <th>
                                                Nhà trọ ID
                                            </th>
                                            <th>
                                                Tài khoản
                                            </th>
                                            <th>
                                                Nội dung
                                            </th>
                                            <th>
                                                Đánh giá
                                            </th>
                                            <th>
                                                Thời gian
                                            </th>
                                        </tr>
                            
                                    </tfoot>
                                    </table>
                                    <!-- <a href='index.php?page=thembldg'><button type='submit' class='btn-inverse'>Thêm mới</button></a> -->
                 </div>

            </div> 
         </div>
     </div>

  