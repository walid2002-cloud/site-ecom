<?php
ob_start();
include "dbs.php";

$adminid=isset($_COOKIE["uid"]);
$login=isset($_COOKIE["login"]);
if(empty($adminid) && empty($login)){
header("location:login.php");
}else{
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="scss/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>S'inscrire</title>
</head>
<body>


    <div class="containger_sgn">
        <div class="left_logo_signup">
        <h2 style="color: #7d7d7d;border: 4px solid #2196f3;text-align: center;margin: 157px 69px;float: left;padding: 55px 16px;border-radius: 75px;"><span style="color: #2196f3;">MAROC</span>PC</h2>

            <a href="index.php">retour au tableau de bord</a>
        </div>
        <div class="dubugin_sgnup">
        <div class="for_typ_ll">
            <h1>ajouter un administrateur</h1>
            <p>cette page pour ajouter un nouvel administrateur dans votre site</p>

            <?php 

	if (isset($_POST["sub"])) {

		$username=$_POST["username"];
		$email=$_POST["email"];
		$password=$_POST["password"];
		$passwordcnf=$_POST["confirmpass"];

                
    $queryf = "SELECT * FROM `admnistrateur` WHERE (`email` LIKE '%".$email."%') ";
    $stmtf =$connect->myconnections()->prepare($queryf);
    $stmtf->execute();
    $count = $stmtf->rowCount();
    $rowf   = $stmtf->fetch(PDO::FETCH_ASSOC);



		if (  empty($username) or empty($email) or empty($password)) {
            echo"

            <style>
            .error {
                text-align: center;
                background: #ff9595;
                padding: 18px;
                border-radius: 5px;
                margin: 1px;
                float: left;
                width: 100%;
            }
            </style>
            <h3 class='error'>veuillez saisir des données</h3>
            
            
            ";	

		}elseif( $password != $passwordcnf){


            echo"

            <style>
            .error {
                text-align: center;
                background: #ff9595;
                padding: 18px;
                border-radius: 5px;
                margin: 1px;
                float: left;
                width: 100%;
            }
            </style>
            <h3 class='error'>le mot de passe ne correspond pas</h3>
            
            
            ";	
        }elseif($email == $rowf["email"]){

            echo"

            <style>
            .error {
                text-align: center;
                background: #ff9595;
                padding: 18px;
                border-radius: 5px;
                margin: 1px;
                float: left;
                width: 100%;
            }
            </style>
            <h3 class='error'>ce @email existe déjà</h3>
            
            
            ";	
        }else{
            $password=md5($password);
	        $register="INSERT INTO admnistrateur (username,email,password)VALUES(?,?,?) ";
                
            $result=$connect->myconnections()->prepare($register);
            $connect->myconnections()->beginTransaction();
            $result->execute(array($username,$email,$password));

            if($result){
                echo"

                <style>
                .sus {
                    text-align: center;
                    background: #95ffbb;
                    padding: 18px;
                    border-radius: 5px;
                    margin: 1px;
                    float: left;
                    width: 100%;
                }
                </style>
                <h3 class='sus'>L'ajout a réussi</h3>
                
                
                ";
            }			
		}
	
	}

?>
        </div>
        <div class="for_typ_lli">
            <form action="" method="post">
                <input type="text" placeholder="Nom et Prénom" name="username" id="usnm_up">
                <input type="text" placeholder="Email" name="email" id="emml">
                <input type="text" placeholder="Mot de passe" name="password" id="emml">
                <input type="text" placeholder="Confirmez le mot de passe" name="confirmpass" id="emml">
                <button name="sub" id="btn_sgn_up">S'inscrire</button>
            </form>
        </div>
    </div>
    </div>
</body>
</html>
<?php
}
?>