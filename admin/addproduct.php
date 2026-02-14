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
    
    <title>add produit</title>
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

            <?php 

	if (isset($_POST["sub"])) {

		$title=$_POST["title"];
		$price=$_POST["price"];
		$description=$_POST["description"];
		$categorie=$_POST["cate"];


        $file_name1 = $_FILES['im1']['name'];
        $file_name2 = $_FILES['im2']['name'];
        $file_name3 = $_FILES['im3']['name'];
        $file_name4 = $_FILES['im4']['name'];
        $file_name5 = $_FILES['im5']['name'];
        $file_tmp1 =$_FILES['im1']['tmp_name'];
        $file_tmp2 =$_FILES['im2']['tmp_name'];
        $file_tmp3=$_FILES['im3']['tmp_name'];
        $file_tmp4 =$_FILES['im4']['tmp_name'];
        $file_tmp5 =$_FILES['im5']['tmp_name'];

        $extensions1=explode(".",$file_name1);
        $result1=end($extensions1);
        $givall1=strtolower($result1);
        $showmd1=$givall1;
        $newname1=rand(100,1000000000000800000).".".$showmd1;

        $extensions2=explode(".",$file_name2);
        $result2=end($extensions2);
        $givall2=strtolower($result2);
        $showmd2=$givall2;
        $newname2=rand(100,1000000000000800000).".".$showmd2;

        $extensions3=explode(".",$file_name3);
        $result3=end($extensions3);
        $givall3=strtolower($result3);
        $showmd3=$givall3;
        $newname3=rand(100,1000000000000800000).".".$showmd3;

        $extensions4=explode(".",$file_name4);
        $result4=end($extensions4);
        $givall4=strtolower($result4);
        $showmd4=$givall4;
        $newname4=rand(100,1000000000000800000).".".$showmd4;

        $extensions5=explode(".",$file_name5);
        $result5=end($extensions5);
        $givall5=strtolower($result5);
        $showmd5=$givall5;
        $newname5=rand(100,1000000000000800000).".".$showmd5;


		if (  empty($title) or empty($price) or empty($description) or  empty($categorie)
         or empty($file_name1) or empty($file_name2) or empty($file_name3) or empty($file_name4) or empty($file_name5)) {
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
            move_uploaded_file($file_tmp1,$_SERVER["DOCUMENT_ROOT"]."\maroc_pc\pimage\\".$newname1);
            move_uploaded_file($file_tmp2,$_SERVER["DOCUMENT_ROOT"]."\maroc_pc\pimage\\".$newname2);
            move_uploaded_file($file_tmp3,$_SERVER["DOCUMENT_ROOT"]."\maroc_pc\pimage\\".$newname3);
            move_uploaded_file($file_tmp4,$_SERVER["DOCUMENT_ROOT"]."\maroc_pc\pimage\\".$newname4);
            move_uploaded_file($file_tmp5,$_SERVER["DOCUMENT_ROOT"]."\maroc_pc\pimage\\".$newname5);

	       $register="INSERT INTO materiel (title,prix,description,categories,image1,image2,image3,image4,image5,date)VALUES(?,?,?,?,?,?,?,?,?,?) ";
                
           $result=$connect->myconnections()->prepare($register);
            $connect->myconnections()->beginTransaction();
            $result->execute(array($title,$price,$description,$categorie,$newname1,$newname2,$newname3,$newname4,$newname5,date("d/m/y - h:m")));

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
            <form action="" method="post" enctype="multipart/form-data">
                <input type="text" placeholder="TITLE" name="title" id="usnm_up">
                <input type="text" placeholder="PRIX 0 MAD" name="price" id="emml">
                <textarea type="text" placeholder="DESCRIPTION" style="height:200px;" name="description" id="emml"></textarea>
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
                <p style="float:left;clear:both;margin:5px;">Images :</p>

                <input type="file" name="im1" id="emml">
                <input type="file" name="im2" id="emml">
                <input type="file" name="im3" id="emml">
                <input type="file" name="im4" id="emml">
                <input type="file" name="im5" id="emml">

                <button name="sub" id="btn_sgn_up">add</button>
            </form>
        </div>
    </div>
    </div>
</body>
</html>
<?php
}
?>