<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa trọ này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoaphong&id="+id;
                }    
            }
    </script>
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Danh sách phòng</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Phòng ID
                                            </th>
                                            <th>
                                                Nhà trọ ID
                                             </th>
                                            <th>
                                               Phòng tên
                                            </th>
                                            <th>
                                               Mô tả
                                            </th>
                                            <th>
                                                Kiểu phòng
                                            </th>
                                            <th>
                                                Loại phòng
                                            </th>
                                            <th>
                                                Trạng thái phòng
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $tk_user = $_SESSION['TK_USER'];
                                        $query = "  select phong.* from phong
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
                                                    . "<td>$r[5]</td>"
                                                    . "<td>$r[6]</td>"

                                                    . "<td>"
                                                    . "<a href='index.php?page=addttp&id=$r[0]' title='Add'><img src='../cssjsadmin/images/add.png' width='18px'/></a> "
                                                    . "<a href='index.php?page=suaphong&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Phòng ID
                                            </th>
                                            <th>
                                                Nhà trọ ID
                                             </th>
                                            <th>
                                               Phòng tên
                                            </th>
                                            <th>
                                               Mô tả
                                            </th>
                                            <th>
                                                Kiểu phòng
                                            </th>
                                            <th>
                                                Loại phòng
                                            </th>
                                            <th>
                                                Trạng thái phòng
                                            </th>
                                        </tr>
                                    </tfoot>
                                    </table>
                                    <a href='index.php?page=themphong'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                 </div>

            </div> 
         </div>
     </div>

  