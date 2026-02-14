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
    
    <title>S'inscrire</title>
</head>
<body>


    <div class="containger_sgn">

        <div class="dubugin_sgnup">
        <div class="for_typ_ll">
            <?php
            
if (isset($_POST["sub"])) {

    $firstname=$_POST["prenom"];
    $lastname=$_POST["nom"];
    $email=$_POST["email"];
    $password=$_POST["password"];
    $passwordcnf=$_POST["confirmpass"];

            
$queryf = "SELECT * FROM `client` WHERE (`email` LIKE '%".$email."%') ";
$stmtf =$connect->myconnections()->prepare($queryf);
$stmtf->execute();
$count = $stmtf->rowCount();
$rowf   = $stmtf->fetch(PDO::FETCH_ASSOC);

if ($count !=1) {
    $verifieremail = "";
}else {
    $verifieremail = $rowf["email"];
}



    if (  empty($firstname) or empty($email) or empty($lastname) or empty($password) or !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo"

        <style>
        .error {
            text-align: center;
            background: #ff9595;
            padding: 18px;
            border-radius: 5px;
            margin: 1px -6px;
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
            margin: 1px -6px;
            float: left;
            width: 100%;
        }
        </style>
        <h3 class='error'>le mot de passe ne correspond pas</h3>
        
        
        ";	
    }elseif($email == $verifieremail){

        echo"

        <style>
        .error {
            text-align: center;
            background: #ff9595;
            padding: 18px;
            border-radius: 5px;
            margin: 1px -6px;
            float: left;
            width: 100%;
        }
        </style>
        <h3 class='error'>ce @email existe déjà</h3>
        
        
        ";	
    }else{
        $password=md5($password);
        $register="INSERT INTO client (prenom,nom,email,password)VALUES(?,?,?,?) ";
            
        $result=$connect->myconnections()->prepare($register);
        $connect->myconnections()->beginTransaction();
        $result->execute(array($firstname,$lastname,$email,$password));

        if($result){
            echo"

            <style>
            .sus {
                text-align: center;
                background: #95ffbb;
                padding: 18px;
                border-radius: 5px;
                margin: 1px -6px;
                float: left;
                width: 100%;
            }
            </style>
            <h3 class='sus'>L'ajout a réussi</h3>
            ";
            $times=2;
            $pages="login.php";
            print '<meta http-equiv="refresh" content="'.$times.';url='.$pages.'">';

        }			
    }

}
            ?>
            <h1>S'inscrire maintenant</h1>
            <p>Vous pouvez vous inscrire maintenant est gratuit pour vous simplement vous inscrire et obtenir votre propre compte et voyager avec nous maintenant
            </p>
        </div>
        <style>
            .for_typ_ll h1 {
                float: none;
            }
            .containger_sgn {
                margin: 67px auto;
                height: 544px;
                width: 489px;
                background-color: rgb(242 242 242);
                box-shadow: 0px 0px 16px 4px #8a8a8a;
                padding: 10px;
            }
            .for_typ_ll {
                float: right;
                width: 482px;
                height: 126px;
                text-align: center;
                clear: both;
                margin: 31px auto;
            }
        </style>
        <div class="for_typ_lli">
            <form action="" method="POST">
                <input type="text" placeholder="Prénom" name="prenom" id="usnm_up">
                <input type="text" placeholder="Nom de famille" name="nom" id="usnm_up">
                <input type="text" placeholder="Email"name="email"  id="emml">
                <input type="text" placeholder="Mot de passe"name="password"  id="emml">
                <input type="text" placeholder="Confirmez le mot de passe" name="confirmpass" id="emml">
                <button id="btn_sgn_up" name="sub" style="background:#2196f3;">S'inscrire</button>
                <a href="index.php" style="float: left;margin: 16px 8px;color: black;font-weight: 500;">Retour à la page d'accueil</a>

            </form>
        </div>
    </div>
    </div>
</body>
</html>
<?php 
    }
?>