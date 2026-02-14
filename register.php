<?php 
include "dbs.php";

	if (isset($_POST["sub"])) {

		$firstname=$_POST["firstname"];
		$lastname=$_POST["lastname"];
		$email=$_POST["email"];
		$password=md5($_POST["password"]);
		$permission=0;

		if ( empty($firstname) or empty($lastname) or empty($email) or empty($password) or !filter_var($email, FILTER_VALIDATE_EMAIL)) {
		
			print("please enter all information ");		

		}else{
	        $register="INSERT INTO client (nom,prenom,email,password,permission)VALUES(?,?,?,?,?) ";
                
            $result=$connect->myconnections()->prepare($register);
            $connect->myconnections()->beginTransaction();
            $result->execute(array($firstname,$lastname,$email,$password,$permission));

            if($result){
                echo"
                the register was success";
            }			
		}
	
	}

?>

<form action="" method="post"> 
	<input type="text" placeholder="firstname" name="firstname"><br>
	<input type="text" placeholder="lastname" name="lastname"><br>
	<input type="text" placeholder="email" name="email"><br>
	<input type="text" placeholder="password" name="password"><br>
	<button name="sub">register</button>
</form>