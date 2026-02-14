<?php 
ob_start();
include "dbs.php";
$userid=isset($_COOKIE["u_id"]);
$login=isset($_COOKIE["u_login"]);
	if (!empty($userid) && !empty($login)) {
        header("location:index.php");

	}else{



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="admin/scss/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Sign in</title>
</head>
<body>
<style>

</style>

    <div class="containger">
    <div class="toptop">
        <img style="margin: -62px" src="assets/images/a4c9ceba2b72d01c2ea8095cf34d74c3.png" alt="" id="loginimg">
    </div>
    <div class="formlgi">
        <?php
        
	if (isset($_POST["sign"])) {

		$email=$_POST["email"];
		$password=md5($_POST["password"]);

		if ( empty($email) or empty($password) or !filter_var($email, FILTER_VALIDATE_EMAIL)) {
		
			
            echo "
            <style>
              #err1{
                  display: block;
                  float: left;
                  background: #ffa4a4;
                  width: 94%;
                  margin: 14px;
                  padding: 18px;
                  text-align: center;
                  font-weight: 600;
                  border-radius: 4px;
                  color: #484848;
              }
              
            </style>
            ";	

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
                      echo  $useridd=$row['id'];
                           
                    
                     setcookie("u_id","$useridd",time() + (10 * 365 * 24 * 60 * 60)); 
                     setcookie("u_login","1",time() + (10 * 365 * 24 * 60 * 60)); 
                     header("location:index.php");
                      }else{
                      	echo "
                          <style>
                            #err{
                                float: left;
                                background: #ffa4a4;
                                width: 94%;
                                margin: 14px;
                                padding: 18px;
                                text-align: center;
                                font-weight: 600;
                                border-radius: 4px;
                                color: #484848;
                            }
                          </style>
                         <p  id='err'>Email ou le mot de passe est incorrect</p>

                          ";
                      }


		}
	
	}


        ?>
        <p  id="err1">Veuillez remplir les informations</p>
        <form action="" method="post">
            <input type="text" placeholder="@Email" name="email" id="inplog">
            <input type="password" placeholder="Mot de passe" name="password" id="inplog">

    </div>
    <div class="btnlogin">
    <a href="#" id="frgt">Mot de passe oublié ?</a>

        <input type="submit" name="sign" value="S'identifier" id="inplogs">
        </form>
        <a style="text-align: center;" href="signup.php" id="inplogss">S'inscrire</a>
    </div>
    <div class="stito">
    <a href="index.php" id="cnsl">Retour à la page d'accueil</a>
    </div>
    </div>
</body>
</html>

<?php
	}

?>

