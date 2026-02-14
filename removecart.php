<?php
ob_start();
include "dbs.php";
$userid=isset($_COOKIE["u_id"]);
$login=isset($_COOKIE["u_login"]);

if (!empty($userid) && !empty($login)) {
    if(!empty($_GET["remove"])){


        $idproduct=  $_GET["remove"];  
           
        $userid=$_COOKIE["u_id"];

                            
        $querycpf = "select * from `cart` where p_id=$idproduct";
        $stmtfcpf =$connect->myconnections()->prepare($querycpf);
        $stmtfcpf->execute();
        $countfcpf = $stmtfcpf->rowCount();
        $rowfcp   = $stmtfcpf->fetch(PDO::FETCH_ASSOC);
        if ($countfcpf !=1) {
            header("location:404.php");
        }else {

            $sql = "DELETE FROM cart WHERE  p_id=$idproduct";
            $stmt= $connect->myconnections()->prepare($sql);
            $stmt->execute();
            
        
            if($stmt){
             header("location:category.php");
            }	
        }

   
    }else {
        header("location:404.php");
    }


    if(!empty($_GET["removec"])){


        $idproduct=  $_GET["removec"];             
        $userid=$_COOKIE["u_id"];

                            
        $querycpf = "select * from `cart` where p_id=$idproduct";
        $stmtfcpf =$connect->myconnections()->prepare($querycpf);
        $stmtfcpf->execute();
        $countfcpf = $stmtfcpf->rowCount();
        $rowfcp   = $stmtfcpf->fetch(PDO::FETCH_ASSOC);
        if ($countfcpf !=1) {
            header("location:404.php");
        }else {

            $sql = "DELETE FROM cart WHERE  p_id=$idproduct";
            $stmt= $connect->myconnections()->prepare($sql);
            $stmt->execute();
            
        
            if($stmt){
             header("location:cart.php");
            }	
        }

   
    }else {
        header("location:category.php");
    }
}else {
    header("location:index.php");
}

?>