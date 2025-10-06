
<script>
    function check(id)
            {
                if(confirm("Bạn có muốn xóa địa điểm này không ?")==true)
                {
                    //chuyen den trang xoa
                    window.location="index.php?page=xoadiadiem&id="+id;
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
                                                Địa điểm ID
                                            </th>
                                            <th>
                                                Địa điểm tên
                                            </th>
                                            <th>
                                                Địa điểm loại
                                            </th>
                                            <th>
                                                Địa điểm vĩ độ
                                            </th>
                                            <th>
                                                Địa điểm kinh độ
                                            </th>
                                            <th>
                                                Địa điểm ảnh
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                        $query = "select * from diadiem";
                  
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
                                                    
                                                   
                                                    . "<td>"
                                                    . "<a href='index.php?page=suadiadiem&id=$r[0]' title='Edit'><img src='../cssjsadmin/images/edit.png' width='18px'/></a> "

                                                    ."<a onclick='check($r[0])' href='#' title='Delete'><img src='../cssjsadmin/images/delete.png'width='18px'/></a>"
                                                    . "</td>"
                                                 . "</tr>";

                                      }
                                      ?>
                                    </tbody> 
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Địa điểm ID
                                            </th>
                                            <th>
                                                Địa điểm tên
                                            </th>
                                            <th>
                                                Địa điểm loại
                                            </th>
                                            <th>
                                                Địa điểm vĩ độ
                                            </th>
                                            <th>
                                                Địa điểm kinh độ
                                            </th>
                                            <th>
                                                Địa điểm ảnh
                                            </th>
                                        </tr>
                            
                                    </tfoot>
                                    </table>
                                    <a href='index.php?page=themdiadiem'><button type='submit' class='btn-inverse'>Thêm mới</button></a>
                 </div>

            </div> 
         </div>
     </div>

  