<?php 
ob_start();
include "dbs.php";
	$userid=isset($_COOKIE["u_id"]);
	$login=isset($_COOKIE["u_login"]);
	if (!empty($userid) && !empty($login)) {
            setcookie("u_id","",time() + (10 * 365 * 24 * 60 * 60)); 
            setcookie("u_login","",time() + (10 * 365 * 24 * 60 * 60)); 
			header("location:index.php");

	}else{
    header("location:index.php");
}
	

?>