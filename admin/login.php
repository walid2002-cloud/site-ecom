<?php
ob_start();
include "dbs.php";
$adminid=isset($_COOKIE["uid"]);
$login=isset($_COOKIE["login"]);
if(!empty($adminid) && !empty($login)){
header("location:index.php");
}else{

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="scss/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Sign in</title>
</head>
<body>


    <div class="containger">
    <div class="toptop">
        <h2 style="color: #7d7d7d;border: 4px solid #2196f3;text-align: center;margin: 11px 127px;float: left;padding: 58px 16px;border-radius: 75px;"><span style="color: #2196f3;">MAROC</span>PC</h2>
    </div>
    <div class="formlgi">
    <?php 

  if (isset($_POST["sub"])){
      
    $email=$_POST["email"];
    $password=md5($_POST["password"]);
    if ( !empty($email) && !empty($password)) {


    

                    
                      $query = "select * from `admnistrateur` where `email`=:email";
                      $stmt =$connect->myconnections()->prepare($query);
                      $stmt->bindParam('email', $email, PDO::PARAM_STR);
                      $stmt->execute();
                      $count = $stmt->rowCount();
                      $row   = $stmt->fetch(PDO::FETCH_ASSOC);
                      if ($count==1) {
                      $emails=$row["email"];
                      $usid=$row["id"];
                      }

                      

                      $querys = "select * from `admnistrateur` where `email`=:emails ";
                      $stmts =$connect->myconnections()->prepare($querys);
                      $stmts->bindParam('emails', $emails, PDO::PARAM_STR);
                      $stmts->execute();
                      $countx = $stmts->rowCount();
                      $rowx   = $stmts->fetch(PDO::FETCH_ASSOC);

            if($count == 1 && !empty($row) && $row['email'] == $email && $password== $rowx['password'] ) {
                       
                    
                    //    setcookie("uid",$row['u_id'],time() + (10 * 365 * 24 * 60 * 60)); 
                     //   setcookie("login","1",time() + (10 * 365 * 24 * 60 * 60)); 

                       // include "welcome_message.php";
                      //  redirects(3,"index.php");
                      setcookie("uid",$row['id'],time() + (10 * 365 * 24 * 60 * 60)); 
                      setcookie("login","1",time() + (10 * 365 * 24 * 60 * 60)); 

                      echo "
                        
                      <style>
                      .hhss{
                          text-align: center;
                          background: #ff9595;
                          padding: 18px;
                          border-radius: 5px;
                          margin: 1px;
                          float: left;
                          width: 100%;
                      }
                      </style>
                      <h3 class='hhss'>YOUR LOGIN NOW<h3>";
                        header("location:index.php");
                    
                      }else{
                       //// include "error.php";      
                       // redirects(2,"pages_shower.php?pages=login");

                        echo "
                        
                        <style>
                        .hhs{
                            text-align: center;
                            background: #ff9595;
                            padding: 18px;
                            border-radius: 5px;
                            margin: 1px;
                            float: left;
                            width: 100%;
                        }
                        </style>
                        <h3 class='hhs'>ACCES NON AUTORISE<h3>";
                      }

                      }else{
                       echo "
                        
                       <style>
                       .hhs{
                           text-align: center;
                           background: #ff9595;
                           padding: 18px;
                           border-radius: 5px;
                           margin: 1px;
                           float: left;
                           width: 100%;
                       }
                       </style>
                       <h3 class='hhs'>please enter all information <h3>";  

    }
  
  }

?>

        <form action="" method="POST">
            <input type="text" placeholder="@Email" name="email" id="inplog">
            <input type="password" placeholder="Mot de passe" name="password" id="inplog">
            <button name="sub"  id="inplogs">S'identifier</button>


        </form>

    </div>
    <div class="btnlogin">
    <a href="#" id="frgt">Mot de passe oublié ?</a>
    </div>
    <div class="stito">
    <a href="../Home.html" id="cnsl">Retour à la page d'accueil</a>
    </div>
    </div>
</body>
</html>
<?php
}

?>