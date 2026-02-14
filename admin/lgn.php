<?php 
ob_start();
include "dbs.php";

	if (isset($_POST["sub"])) {

		$email=$_POST["email"];
		$password=md5($_POST["password"]);

		if ( empty($email) or empty($password)) {
		
			print("please enter all information ");		

		}else{

                    
                      $query = "select * from `client` where `email`=:email";
                      $stmt =$connect->myconnections()->prepare($query);
                      $stmt->bindParam('email', $email, PDO::PARAM_STR);
                      $stmt->execute();
                      $count = $stmt->rowCount();
                      $row   = $stmt->fetch(PDO::FETCH_ASSOC);
                   	  if ($count==1) {
                      $emails=$row["email"];
                   	  }



                      $querys = "select * from `client` where `email`=:emails ";
                      $stmts =$connect->myconnections()->prepare($querys);
                      $stmts->bindParam('emails', $emails, PDO::PARAM_STR);
                      $stmts->execute();
                      $countx = $stmts->rowCount();
                      $rowx   = $stmts->fetch(PDO::FETCH_ASSOC);

						if($count == 1 && !empty($row) && $row['email'] == $email && $password== $rowx['password'] ) {
                       
                    
                      setcookie("uid",$row['id'],time() + (10 * 365 * 24 * 60 * 60)); 
                      setcookie("login","1",time() + (10 * 365 * 24 * 60 * 60)); 
                        
                      //  $_SESSION["uid"]=$row['u_id'];
                       // $_SESSION["login"]=1;
                        // echo"hello to your account";

                       // include "welcome_message.php";
                      //  redirects(3,"index.php");
						echo "your login was successfully";
                      }else{
                       //// include "error.php";      
                       // redirects(2,"pages_shower.php?pages=login");
                      	echo "Please enter correct information";
                      }


		}
	
	}

	$userid=isset($_COOKIE["uid"]);
	$login=isset($_COOKIE["login"]);
	if (!empty($userid) && !empty($login)) {
		echo"your login now";
		echo $userid." | ".$login;
		echo "<a href='logout.php'>logout</a>";
	}else{



?>

<form action="" method="post"> 
	<input type="text" placeholder="email" name="email"><br>
	<input type="text" placeholder="password" name="password"><br>
	<button name="sub">login</button>
</form>

<?php
	}

?>

<?php
        $secondnm=$_COOKIE["uid"];
      echo $secondnm;
        $connect=new mysconnect();
        $query = "select * from `admnistrateur` where `id`=:secondnm ";
        $stmt =$connect->myconnections()->prepare($query);
        $stmt->bindParam('secondnm', $secondnm, PDO::PARAM_STR);
        $stmt->execute();
        $count = $stmt->rowCount();
        $row   = $stmt->fetch(PDO::FETCH_ASSOC);

      
       // echo strtoupper(substr($showsf, 0, 1));
?>