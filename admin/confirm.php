<?php
ob_start();
include "dbs.php";

$adminid=isset($_COOKIE["uid"]);
$login=isset($_COOKIE["login"]);
if(empty($adminid) && empty($login)){
header("location:login.php");
}else{
if(!empty($_GET["commandid"])){
$idcomd=$_GET["commandid"];
$status=1;


$sql = "UPDATE commande_client SET status=?  WHERE id=?";
$stmt= $connect->myconnections()->prepare($sql);
$stmt->execute([$status,$idcomd]);
header("location:index.php");
}
?>



<?php
}
?>