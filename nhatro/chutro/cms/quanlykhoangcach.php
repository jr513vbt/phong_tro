
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoakhoangcach&id="+id;
                }    
            }
    </script>
   
             <div class="span9">
                 <div class="content">
                   <div class="">
                      <div class="">
                        <h3>Quản lý khoảng cách các nhà trọ</h3>
                      </div>
                       
                       <div class="module-body table">
                            <table cellpadding="0" cellspacing="0" border="1px" class="datatable-1 table display"
                                width="100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                Khoảng cách ID
                                            </th>
                                            <th>
                                                Nhà trọ
                                            </th>
                                            <th>
                                                Địa điểm
                                            </th>
                                            <th>
                                                Khoảng cách
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $tk_user = $_SESSION['TK_USER'];
                                        $query = "  select khoangcach.* from khoangcach
                                                        join nhatro on khoangcach.KC_NT = nhatro.NT_ID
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
                                                    
                                                   
                                                    . "<td>"
                                                    . "<a href='index.php?page=suakhoangcach&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Khoảng cách ID
                                            </th>
                                            <th>
                                                Nhà trọ
                                            </th>
                                            <th>
                                                Địa điểm
                                            </th>
                                            <th>
                                                Khoảng cách
                                            </th>
                                        </tr>
                            
                                    </tfoot>
                                    </table>
                                    <a href='index.php?page=themkhoangcach'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                 </div>

            </div> 
         </div>
     </div>

  