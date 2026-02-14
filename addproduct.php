<?php
ob_start();
include "dbs.php";
$userid=isset($_COOKIE["u_id"]);
$login=isset($_COOKIE["u_login"]);

if (!empty($userid) && !empty($login)) {
    if(!empty($_GET["add"])){

  
        $idproduct=$_GET["add"];
        $userid=$_COOKIE["u_id"];

                            
        $querycpf = "select * from `materiel` where id=$idproduct";
        $stmtfcpf =$connect->myconnections()->prepare($querycpf);
        $stmtfcpf->execute();
        $countfcpf = $stmtfcpf->rowCount();
        $rowfcp   = $stmtfcpf->fetch(PDO::FETCH_ASSOC);
        if ($countfcpf !=1) {
            header("location:404.php");
        }else {
            $register="INSERT INTO cart (p_id,u_id,prix)VALUES(?,?,?) ";
            $result=$connect->myconnections()->prepare($register);
            $connect->myconnections()->beginTransaction();
            $result->execute(array($idproduct,$userid,$rowfcp["prix"]));
        
            if($result){
             header("location:category.php");
            }	
        }

   
    }else {
        header("location:404.php");
    }

}else {
    header("location:index.php");
}

?>