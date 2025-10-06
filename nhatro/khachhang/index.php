<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link type="text/css" href="../cssjsadmin/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="../cssjsadmin/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link type="text/css" href="../cssjsadmin/css/theme.css" rel="stylesheet">
    <link type="text/css" href="../cssjsadmin/images/icons/css/font-awesome.css" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
        rel='stylesheet'>

</head>

<body>
<?php
        include __DIR__ .'/includes/header.php';
        
    ?>
<?php
        session_start();
        if(!isset($_SESSION['login_kh']))
            header("location:../../index.php");
      ?>
<div class="wrapper">
    <div class="container">
        <div class="row">
            <div class="span3">
                <?php
                    include __DIR__ ."/includes/connect.php";
                    include __DIR__ .'/includes/sidebar.php';

                ?>
            </div>
                <?php
                if(isset($_REQUEST['page']))
                {
                   $page=$_REQUEST['page'];
                   switch ($page)
                    {
                        
                        case "dstk":
                            include "cms/danhsachtaikhoan.php";
                            break;
                        case "dsnt":
                            include "cms/danhsachnhatro.php";
                            break; 
                        case "dspt":
                            include "cms/danhsachphong.php";
                            break;
                        case "dsldp":
                            include "cms/danhsachlichdatphong.php";
                            break;
                        case "qldp":
                            include "cms/quanlydatphong.php";
                            break;
                        case "qldd":
                            include "cms/quanlydiadiem.php";
                            break;
                        case "qlkc":
                            include "cms/quanlykhoangcach.php";
                            break;
                        case "bldg":
                            include "cms/binhluandanhgia.php";
                            break;
                        case "dskh":
                            include "cms/danhsachkhachhang.php";
                            break;    
                        case "dsct":
                            include "cms/danhsachchutro.php";
                            break;

                        ////////////////////     
                        case "themtaikhoan":
                            include "cms/themtaikhoan.php";
                            break;                                
                        case "xoataikhoan":
                            include "cms/xoataikhoan.php";
                            break;          
                        case "suataikhoan":
                            include "cms/suataikhoan.php";
                            break;    

                        case "themtro":
                            include "cms/themnhatro.php";
                            break;
                        case "suatro":
                            include "cms/suanhatro.php";
                            break;
                        case "xoatro":
                            include "cms/xoanhatro.php";
                            break;

                        case "themphong":
                            include "cms/themphong.php";
                            break;
                        case "suaphong":
                            include "cms/suaphong.php";
                            break;
                        case "xoaphong":
                            include "cms/xoaphong.php";
                            break;
                        
                        case "exportldp":
                            include "cms/exportldp.php";
                            break;
                        case "xoaldp":
                            include "cms/xoaldp.php";
                            break;

                        // case "themdatphong":
                        //     include "cms/themdatphong.php";
                        //     break;
                        case "duyetdatphong":
                            include "cms/duyetdatphong.php";
                            break;
                        // case "suadatphong":
                        //     include "cms/suadatphong.php";
                        //     break;
                        case "xoadatphong":
                            include "cms/xoadatphong.php";
                            break;

                        case "themdiadiem":
                            include "cms/themdiadiem.php";
                            break;
                        case "suadiadiem":
                            include "cms/suadiadiem.php";
                            break;
                        case "xoadiadiem":
                            include "cms/xoadiadiem.php";
                            break;
                        
                        case "themkhoangcach":
                            include "cms/themkhoangcach.php";
                            break;
                        case "suakhoangcach":
                            include "cms/suakhoangcach.php";
                            break;
                        case "xoakhoangcach":
                            include "cms/xoakhoangcach.php";
                            break;

                        case "thembldg":
                            include "cms/thembldg.php";
                            break;
                        case "suabldg":
                            include "cms/suabldg.php";
                            break;
                        case "xoabldg":
                            include "cms/xoabldg.php";
                            break;
                        /////////////////////
                        case "themkhachhang":
                            include "cms/themkhachhang.php";
                            break;
                        case "suakhachhang":
                            include "cms/suakhachhang.php";
                            break;
                        case "xoakhachhang":
                            include "cms/xoakhachhang.php";
                            break;

                        case "themchutro":
                            include "cms/themchutro.php";
                            break;
                        case "suachutro":
                            include "cms/suachutro.php";
                            break;
                        case "xoachutro":
                            include "cms/xoachutro.php";
                            break;
                        
                        case 'logout';
                            include "cms/logout.php";
                                break;
                       
                        
                    }
                
                }
            
               ?>
           
            
        </div>
    </div>
                            <!--/.container-->
</div>
                        <!--/.wrapper-->

         <?php
            include __DIR__.'/includes/footer.php';
         ?>
   <script src="../cssjsadmin/ckeditor/ckeditor.js" type="text/javascript"></script>
	<script src="../cssjsadmin/scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
    <script src="../cssjsadmin/scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="../cssjsadmin/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../cssjsadmin/scripts/flot/jquery.flot.js" type="text/javascript"></script>
    <script src="../cssjsadmin/scripts/flot/jquery.flot.pie.js" type="text/javascript"></script>
    <script src="../cssjsadmin/scripts/common.js" type="text/javascript"></script>
    <script src="../cssjsadmin/scripts/datatables/jquery.dataTables.js" type="text/javascript"></script>
</body>

</html>
