<?php
ob_start();
include "dbs.php";

$adminid=isset($_COOKIE["uid"]);
$login=isset($_COOKIE["login"]);
if(empty($adminid) && empty($login)){
header("location:login.php");
}else{

            
    $querycp = "select * from `catogories`";
    $stmtfcp =$connect->myconnections()->prepare($querycp);
    $stmtfcp->execute();
    $countfcp = $stmtfcp->rowCount();
    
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


    <div class="containger_sgn" style="height: auto;">
        <div class="left_logo_signup" style="    margin: 133px 0px;">
        <h2 style="color: #7d7d7d;border: 4px solid #2196f3;text-align: center;margin: 224px 69px;float: left;padding: 55px 16px;border-radius: 75px;"><span style="color: #2196f3;">MAROC</span>PC</h2>

            <a href="index.php">retour au tableau de bord</a>
        </div>
        <div class="dubugin_sgnup">
        <div class="for_typ_ll" style="height:auto;">
            <h1>ajouter un produit</h1>
            <p>cette page pour ajouter un nouvel produit dans votre site</p>

            <?php 
        $id=$_GET["prodid"];
        $querycpw = "select * from `materiel` where  id=$id";
        $stmtfcpw =$connect->myconnections()->prepare($querycpw);
        $stmtfcpw->execute();
        $countfcpw = $stmtfcpw->rowCount();
        $rowfcpw  = $stmtfcpw->fetch(PDO::FETCH_ASSOC);

	if (isset($_POST["sub"])) {
       

		$title=$_POST["title"];
		$price=$_POST["price"];
		$description=$_POST["description"];
		$categorie=$_POST["cate"];
            



		if (  empty($title) or empty($price) or empty($description) or  empty($categorie)) {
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


        }else{

	       $register="UPDATE materiel SET title=?,prix=?,description=?,categories=?,date=?  WHERE id=$id ";
                
           $result=$connect->myconnections()->prepare($register);
            $connect->myconnections()->beginTransaction();
            $result->execute([$title,$price,$description,$categorie,date("d/m/y - h:m")]);

      //      if($result){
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
           // }			
		}
	
	}

?>
        </div>
        <div class="for_typ_lli" >
            <form action="" method="post" >
                <input type="text" value="<?php echo $rowfcpw["title"]; ?>" placeholder="TITLE" name="title" id="usnm_up">
                <input type="text" value="<?php echo $rowfcpw["prix"]; ?>" placeholder="PRIX 0 MAD" name="price" id="emml">
                <textarea type="text"  placeholder="DESCRIPTION" style="height:200px;" name="description" id="emml">
                <?php echo $rowfcpw["description"]; ?>
            </textarea>
                <p style="float:left;margin:0px 5px;">Categories :</p>
                <select name="cate">
                    <?php
                    while($rowfcp   = $stmtfcp->fetch(PDO::FETCH_ASSOC)){

                    
                    ?>
                    <option value="<?php echo $rowfcp["c_id"]; ?>"><?php echo $rowfcp["c_name"]; ?></option>
                    <?php
                    }
                    ?>
                </select>

                <button name="sub" id="btn_sgn_up">edit</button>
            </form>
        </div>
    </div>
    </div>
</body>
</html>
<?php
}
?>