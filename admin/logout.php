<?php 
ob_start();
include "dbs.php";
	$userid=isset($_COOKIE["uid"]);
	$login=isset($_COOKIE["login"]);
	if (!empty($userid) && !empty($login)) {

            setcookie("uid","",time() + (10 * 365 * 24 * 60 * 60)); 
            setcookie("login","",time() + (10 * 365 * 24 * 60 * 60)); 
            header("location:login.php");
	}else{
        header("location:login.php");

}
	

?>