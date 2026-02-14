<?php
ob_start();
$adminid=isset($_COOKIE["uid"]);
$login=isset($_COOKIE["login"]);
if(empty($adminid) && empty($login)){
header("location:login.php");
}else{
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Marocpc Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="./vendors/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="./vendors/chartist/chartist.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="./images/favicon.png" />
  </head>
  <body>
  <?php
include "dbs.php";
        $secondnm=$_COOKIE["uid"];
        $connect=new mysconnect();
        $query = "select * from `admnistrateur` where `id`=:secondnm ";
        $stmt =$connect->myconnections()->prepare($query);
        $stmt->bindParam('secondnm', $secondnm, PDO::PARAM_STR);
        $stmt->execute();
        $count = $stmt->rowCount();
        $row   = $stmt->fetch(PDO::FETCH_ASSOC);
      

        
        $queryf = "select * from `admnistrateur`";
        $stmtf =$connect->myconnections()->prepare($queryf);
        $stmtf->execute();
        $countf = $stmtf->rowCount();
        $rowf   = $stmtf->fetch(PDO::FETCH_ASSOC);

        
        
        $queryc = "select * from `client`";
        $stmtfc =$connect->myconnections()->prepare($queryc);
        $stmtfc->execute();
        $countfc = $stmtfc->rowCount();
        $rowfc   = $stmtfc->fetch(PDO::FETCH_ASSOC);
        
        
        $querycp = "select * from `materiel` order by id desc";
        $stmtfcp =$connect->myconnections()->prepare($querycp);
        $stmtfcp->execute();
        $countfcp = $stmtfcp->rowCount();
        


        $querycpd = "select sum(prix) AS prix_sum from `commande_client`";
        $stmtfcpd =$connect->myconnections()->prepare($querycpd);
        $stmtfcpd->execute();
        $countfcpd = $stmtfcpd->rowCount();
        $rowfcpd   = $stmtfcpd->fetch(PDO::FETCH_ASSOC);

        $que = "SELECT *  FROM `commande_client` ORDER BY id DESC";
        $spd =$connect->myconnections()->prepare($que);
        $spd->execute();
        $copd = $spd->rowCount();


       // echo strtoupper(substr($showsf, 0, 1));
?>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="navbar-brand-wrapper d-flex align-items-center">
          <a class="navbar-brand brand-logo" href="index.php">
            <h3 style="font-size: 15px;color: white;">MAROCPC-<span style="    color: #1bdbe0;">ADMIN</span></h3>
          </a>
          <a class="navbar-brand brand-logo-mini" href="index.php"><img src="images/logo-mini.svg" alt="logo" /></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center flex-grow-1">
          <h5 class="mb-0 font-weight-medium d-none d-lg-flex">Bienvenue dans le tableau de bord!!</h5>
          <ul class="navbar-nav navbar-nav-right ml-auto">


            <li class="nav-item dropdown d-none d-xl-inline-flex user-dropdown">
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle ml-2" src="images/face8.jpg" alt="Profile image"> <span class="font-weight-normal"><?php echo  $row["username"]; ?></span></a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="images/face8.jpg" alt="Profile image">
                  <p class="mb-1 mt-3"><?php echo  $row["email"]; ?></p>
                  <p class="font-weight-light text-muted mb-0"></p>
                </div>
                <a class="dropdown-item" href="profile.php?edit=<?php echo $row["id"]; ?>"><i class="dropdown-item-icon icon-user text-primary"></i>Mon profil<span class="badge badge-pill badge-danger">1</span></a>
                <a class="dropdown-item" href="logout.php"><i class="dropdown-item-icon icon-power text-primary"></i>Se Déconnecter</a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="icon-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="profile-image">
                  <img class="img-xs rounded-circle" src="images/face8.jpg" alt="profile image">
                  <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                  <p class="profile-name"><?php echo  $row["username"]; ?></p>
                  <p class="designation">Administrator</p>
                </div>
              </a>
            </li>
            <li class="nav-item nav-category">
              <span class="nav-link">Tableau de bord</span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <span class="menu-title">Tableau de bord</span>
                <i class="icon-screen-desktop menu-icon"></i>
              </a>
            </li>
          </ul>
        </nav>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Quick Action Toolbar Starts-->
            <div class="row quick-action-toolbar">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-header d-block d-md-flex">
                    <h5 class="mb-0">Actions rapides</h5>
                    <p class="ml-auto mb-0"><i class="icon-bulb"></i></p>
                  </div>
                  <div class="d-md-flex row m-0 quick-action-btns" role="group" aria-label="Quick action buttons">
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <a href='signup.php' class="btn px-0"> <i class="icon-user mr-2"></i> ajouter un administrateur</a>
                    </div>
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <a href='addproduct.php' class="btn px-0"> <i class="icon-basket mr-2"></i> ajouter un produit</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Quick Action Toolbar Ends-->
            <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="d-sm-flex align-items-baseline report-summary-header">
                          <h5 class="font-weight-semibold">Résumé du rapport</h5> <span class="ml-auto">Rapport mis à jour</span> <a href="index.php" class="btn btn-icons border-0 p-2"><i class="icon-refresh"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="row report-inner-cards-wrapper">
                      <div class=" col-md -6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">Ventes totales</span>
                          <h4><?php if ($countfcpd >=1) {
                            echo round($rowfcpd['prix_sum'],2);

                          }else {
                            echo"0";

                          }  ?> DH</h4>
                        </div>
                        <div class="inner-card-icon bg-success">
                          <i class="icon-rocket"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">ADMINISTRATEUR</span>
                          <h4><?php echo $countf;?></h4>
                        </div>
                        <div class="inner-card-icon bg-danger">
                          <i class="icon-briefcase"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">DES PRODUITS</span>
                          <h4><?php echo $countfcp;?></h4>
                        </div>
                        <div class="inner-card-icon bg-warning">
                          <i class="icon-globe-alt"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">UTILISATEURS</span>
                          <h4><?php echo $countfc;?></h4>
                        </div>
                        <div class="inner-card-icon bg-primary">
                          <i class="icon-diamond"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">Ventes</h4>
                    </div>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th class="font-weight-bold">client adresse</th>
                            <th class="font-weight-bold">Montante</th>
                            <th class="font-weight-bold">Date</th>
                            <th class="font-weight-bold">Product ID</th>
                            <th class="font-weight-bold">livrer</th>
                            <th class="font-weight-bold">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                      <?php
                  if ($countfcp >=1 ) {
                    # code...
                  
                       while($ropd   = $spd->fetch(PDO::FETCH_ASSOC)){
    
                            $pid=$ropd["p_id"];
                            $quej = "select * from `materiel` where id=$pid";
                            $stmhc =$connect->myconnections()->prepare($quej);
                            $stmhc->execute();
                            $ncount = $stmhc->rowCount();
                            $rosfc   = $stmhc->fetch(PDO::FETCH_ASSOC);

     


                      ?>
                          <tr>
                            <td>
                            <a href="infocommande.php?commandid=<?php echo $ropd["id"]; ?>"><img class="img-sm rounded-circle" src="images/face8.jpg" alt="profile image"> afficher l'adresse</a>
                            </td>
                            <td><?php 
                                   if($ncount !=1){
                                    echo "ce produit n'est plus";
                                  }else {
                                    echo  $rosfc["prix"]." DH";
                                  }
                             ?></td>
                            <td><?php echo date("d/m/y - h:m"); ?></td>
                            <td>
                            <?php 
                                if($ncount !=1){
                                echo "ce produit n'est plus";
                              }else {
                                echo '<a target="_black" href="../product.php?proid='. $rosfc["id"].'">'.$rosfc["id"].'</a>'; 

                              }
                             ?>
                            </td>
                            <td><?php 
                            
                            if($ncount !=1){
                              echo "ce produit n'est plus";
                            }else {
                            if ($ropd["status"]==1) {
                              echo "La confirmation a réussi";
                            }else {
                              # code...
                            ?><a href="confirm.php?commandid=<?php 
                            echo $ropd["id"]; ?>">confirmer la commande</a><?php }} ?></td>
                            <td>

                            <?php 
                            if($ropd ["status"]==1){
                              
                              ?>
                              <div class="badge badge-success p-2">livré</div>
                              <?php
                              }else{ 
                              ?>
                                <div class="badge badge-danger p-2">En attente</div>
                  
                            <?php   } ?>
                            </td>
                          </tr>
                          

<?php
                      }
                    }else{
                    echo "pas de données";
                  }

?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              
            </div>


            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">Produits</h4>
                    </div>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th class="font-weight-bold">nom de Produit</th>
                            <th class="font-weight-bold">Prix</th>
                            <th class="font-weight-bold">Date</th>
                            <th class="font-weight-bold">Product ID</th>
                            <th class="font-weight-bold">image</th>
                            <th class="font-weight-bold">action</th>
                          </tr>
                        </thead>
                        <tbody>
                      <?php
                  if ($countfcp >=1) {
                    # code...
                       while($rowfcp   = $stmtfcp->fetch(PDO::FETCH_ASSOC)){

     


                      ?>
                          <tr>
                            <td>
                            <a target="_black" href="../product.php?proid=<?php echo $rowfcp["id"]; ?>"><img class="img-sm rounded-circle" src="images/face8.jpg" alt="profile image"> <?php echo $rowfcp["title"]; ?></a>
                            </td>
                            <td><?php echo  $rowfcp["prix"]; ?>DH</td>
                            <td><?php echo $rowfcp["date"]; ?></td>
                            <td><a  target="_black" href="../product.php?proid=<?php echo $rowfcp["id"]; ?>"><?php echo $rowfcp["id"]; ?></a></td>
                            <td><img src="../pimage/<?php echo $rowfcp['image1']; ?>"></td>
                            <td><a href="editproduct.php?prodid=<?php echo $rowfcp["id"]; ?>">Éditer</a></td>
                          </tr>
                          

<?php
                     
                  }
                } else {
                  echo "pas de données";
                }


?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              
            </div>

          </div>

          
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © MAROCPC 2021</span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="./vendors/chart.js/Chart.min.js"></script>
    <script src="./vendors/moment/moment.min.js"></script>
    <script src="./vendors/daterangepicker/daterangepicker.js"></script>
    <script src="./vendors/chartist/chartist.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="./js/dashboard.js"></script>
    <!-- End custom js for this page -->
  </body>
</html>

<?php
}

?>