<?php
ob_start();
include "dbs.php";
$userid=isset($_COOKIE["u_id"]);
$login=isset($_COOKIE["u_login"]);

if (!empty($userid) && !empty($login)) {

        $userid=$_COOKIE["u_id"];
}

?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MAROC PC - Pour les appareils électroniques</title>

    <meta name="keywords" content="HTML5 Template">
    <meta name="description" content="Molla - Bootstrap eCommerce Template">
    <meta name="author" content="p-themes">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/icons/favicon-16x16.png">
    <link rel="manifest" href="assets/images/icons/site.html">
    <link rel="mask-icon" href="assets/images/icons/safari-pinned-tab.svg" color="#666666">
    <link rel="shortcut icon" href="assets/images/icons/favicon.ico">
    <meta name="apple-mobile-web-app-title" content="Molla">
    <meta name="application-name" content="Molla">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/plugins/jquery.countdown.css">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/skins/skin-demo-4.css">
    <link rel="stylesheet" href="assets/css/demos/demo-4.css">
</head>

<body>
    <div class="page-wrapper">
    <header class="header header-intro-clearance header-4">
            <div class="header-top">
                <div class="container">
                    <div class="header-left">
                        <a href="tel:#"><i class="icon-phone"></i>Call: +212 6 123 456 789</a>
                    </div><!-- End .header-left -->

                    <div class="header-right">

                        <ul class="top-menu">
                            <li>
                                <a href="#">Links</a>
                                <ul>

                                    <li>
                                        <div class="header-dropdown">
                                            <p ><?php 
                                            if (!empty($userid) && !empty($login)) {  
                                                $userid=$_COOKIE["u_id"];
                                                $userquery = "select * from `client` where id=$userid";
                                                $getusr =$connect->myconnections()->prepare($userquery);
                                                $getusr->execute();
                                                $countusr = $getusr->rowCount();
                                                $rowuser   = $getusr->fetch(PDO::FETCH_ASSOC);
                                                
                                            echo "<b>Bienvenue </b><span style='color: #39f;font-weight: 500;'>".$rowuser["prenom"]." ".$rowuser["nom"]."</span>";
                                            }
                                            ?></p>
                                        </div>
                                    </li>
                                    <li>
                                    <?php
                                
                                        if (!empty($userid) && !empty($login)) {
                                        echo '<a href="logout.php">Se déconnecter</a></li>';

                                        }else{
                                   
                                    ?>    
                                    <a href="login.php">Connexion</a></li>
                                    <?php 
                                     }
                                    ?>
                                </ul>
                            </li>
                        </ul><!-- End .top-menu -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-top -->

            <div class="header-middle">
                <div class="container">
                    <div class="header-left">
                        <button class="mobile-menu-toggler">
                            <span class="sr-only">Toggle mobile menu</span>
                            <i class="icon-bars"></i>
                        </button>
                        
                        <a href="index.php" class="logo">
                            <h3 style="float: left;color: #69b4ff;">MAROC</h3><h3 style="float: left;">PC</h3>
                        </a>
                    </div><!-- End .header-left -->

                    <div class="header-center">
                        <div class="header-search header-search-extended header-search-visible d-none d-lg-block">
                            <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                            <form action="results.php?result=search" method="post">
                                <div class="header-search-wrapper search-wrapper-wide">
                
                                    <button class="btn btn-primary" name="sub"  type="submit"><i class="icon-search"></i></button>
                                    <input type="text" class="form-control" name="searchings" id="q" placeholder="Search product ..." required>
                                </div><!-- End .header-search-wrapper -->
                            </form>
                        </div><!-- End .header-search -->
                    </div>

                    <div class="header-right">
                        <div class="dropdown compare-dropdown">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Compare Products" aria-label="Compare Products">
                                <div class="icon">
                                    <i class="icon-random"></i>
                                </div>
                                <p>Compare</p>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <ul class="compare-products">
                                    <li class="compare-product">
                                        <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                        <h4 class="compare-product-title"><a href="#">Blue Night Dress</a></h4>
                                    </li>
                                    <li class="compare-product">
                                        <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                        <h4 class="compare-product-title"><a href="#">White Long Skirt</a></h4>
                                    </li>
                                </ul>

                                <div class="compare-actions">
                                    <a href="#" class="action-link">Clear All</a>
                                    <a href="#" class="btn btn-outline-primary-2"><span>Compare</span><i class="icon-long-arrow-right"></i></a>
                                </div>
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .compare-dropdown -->



                        <div class="dropdown cart-dropdown">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                                <div class="icon">
                                    <i class="icon-shopping-cart"></i>
                                    <?php
                                    if (!empty($userid) && !empty($login)) {  
                                        $userid=$_COOKIE["u_id"];
                                                
                                    $querycart = "select * from `cart` where u_id=$userid";
                                    $stmtfcart =$connect->myconnections()->prepare($querycart);
                                    $stmtfcart->execute();
                                    $countcart = $stmtfcart->rowCount();
                                    
                                    
                                        if ($countcart >=1) {
                                            # code...
                                    
                                        ?>
                                        <span class="cart-count"><?php echo $countcart; ?></span>
                                        <?php 
                                        }else { ?>
                                          
                                         <?php
                                        }
                                    }
                                    ?>
                                </div>
                                <p>Cart</p>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="dropdown-cart-products">

                                <?php 
                                if (empty($userid) && empty($login)) { 
                                    
                                }else {
                                    # code...
                                if ($countcart >=1) {

                                while ($rowfcart   = $stmtfcart->fetch(PDO::FETCH_ASSOC)) {
                                $idproduct  =  $rowfcart["p_id"]; 
                                $querycpfo = "select * from `materiel` where id=$idproduct";
                                $stmtfcpfo =$connect->myconnections()->prepare($querycpfo);
                                $stmtfcpfo->execute();
                                $countfcpfo = $stmtfcpfo->rowCount();
                                $rowfcpo   = $stmtfcpfo->fetch(PDO::FETCH_ASSOC);

                                
                                ?>
                                    <div class="product">
                                        <div class="product-cart-details">
                                            <h4 class="product-title">
                                                <a href="#"> <?php echo $rowfcpo["title"]; ?></a>
                                            </h4>

                                            <span class="cart-product-info">
                                                <span class="cart-product-qty">1</span>
                                                x <?php echo $rowfcpo["prix"]; ?> DH
                                            </span>
                                        </div><!-- End .product-cart-details -->

                                        <figure class="product-image-container">
                                            <a href="#" class="product-image">
                                                <img src="pimage/<?php echo $rowfcpo["image1"]; ?>" alt="product">
                                            </a>
                                        </figure>
                                        <a href="#" class="btn-remove" title="Remove Product"><i class="icon-close"></i></a>
                                    </div><!-- End .product -->
                                    <?php 
                                    }
                                }else{

                                }
                            }
                                    ?>
                                </div><!-- End .cart-product -->

                                <div class="dropdown-cart-total">
                                    <span>Total</span>

                                    <span class="cart-total-price"><?php
                                     
                                if (!empty($userid) && !empty($login)) { 
                                    
                                if ($countcart >=1) {
                                    $userid=$_COOKIE["u_id"];  
                                    

                                $sumprice = "select sum(prix) AS sumprice from `cart` where u_id=$userid";
                                $stsumprice =$connect->myconnections()->prepare($sumprice);
                                $stsumprice->execute();
                                $countsum = $stsumprice->rowCount();
                                $rowsumpr   = $stsumprice->fetch(PDO::FETCH_ASSOC);
                              
                                echo round($rowsumpr['sumprice'],2);


                                
                                }
                            }
                                    ?> DH</span>
                                </div><!-- End .dropdown-cart-total -->


                                <div class="dropdown-cart-action">
                                    <a href="cart.php" class="btn btn-primary">voire la panier</a>
                                    <a href="checkout.php" class="btn btn-outline-primary-2"><span>Valider</span><i class="icon-long-arrow-right"></i></a>
                                </div><!-- End .dropdown-cart-total -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .cart-dropdown -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-middle -->

            <div class="sticky-wrapper"><div class="header-bottom sticky-header">
                <div class="container">
                    <div class="header-left">
                        <div class="dropdown category-dropdown">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Browse Categories">
                                Browse Categories <i class="icon-angle-down"></i>
                            </a>

                            <div class="dropdown-menu">
                                <nav class="side-nav">
                                    <ul class="menu-vertical sf-arrows sf-js-enabled" style="touch-action: pan-y;">
                                        <li class="item-lead"><a href="#">Daily offers</a></li>
                                        <li class="item-lead"><a href="#">Gift Ideas</a></li>
                                        <li><a href="category.php">Ordinateur et ordinateur portable</a></li>
                                        <li><a href="category.php">Caméras digitales</a></li>
                                        <li><a href="category.php">les smartphones</a></li>
                                        <li><a href="category.php">Télévisions</a></li>
                                        <li><a href="category.php">montres intelligentes</a></li>
                                        <li><a href="category.php">l'audio</a></li>
                                     </ul><!-- End .menu-vertical -->
                                </nav><!-- End .side-nav -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .category-dropdown -->
                    </div><!-- End .header-left -->

                    <div class="header-center">
                        <nav class="main-nav">
                            <ul class="menu sf-arrows sf-js-enabled" style="touch-action: pan-y;">
                                <li >
                                    <a href="index.php" class="sf-with-ul">ACCEIL</a>

                                </li>
                                <li class="megamenu-container active">
                                    <a href="category.php" class="sf-with-ul">Boutique</a>
                                </li>
                                <li >
                                    <a href="contact.php" class="sf-with-ul">Contactez-nous</a>

                                </li>
                                <li>
                                    <a href="blog.php" class="sf-with-ul">Blog</a>
                                </li>
                               
                            </ul><!-- End .menu -->
                        </nav><!-- End .main-nav -->
                    </div><!-- End .header-center -->

                    <div class="header-right">
                        <i class="la la-lightbulb-o"></i><p>Autorisation<span class="highlight">&nbsp;Jusqu'à 30% Off</span></p>
                    </div>
                </div><!-- End .container -->
            </div></div><!-- End .header-bottom -->
        </header>

        <main class="main">
        	<div class="page-header text-center" style="background-image: url('assets/images/page-header-bg.jpg')">
        		<div class="container">
        			<h1 class="page-title">Panier<span></span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Acceil</a></li>
                        <li class="breadcrumb-item"><a href="category.php">Boutique</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Panier</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="cart">
	                <div class="container">
	                	<div class="row">
	                		<div class="col-lg-9">
	                			<table class="table table-cart table-mobile">
									<thead>
										<tr>
											<th>Produit</th>
											<th>Prix</th>
											<th></th>
											<th>Total</th>
											<th></th>
										</tr>
									</thead>

									<tbody>
                                        <?php
                                        if (empty($userid) && empty($login)) { 

                                            echo "<h4>Vous n'êtes pas connecté <a href='login.php'><span style='color:#3399ff'>Connecte-toi maintenant<span></a></h4>";

                                    }else {
                                        $userids=$_COOKIE["u_id"];
                                        $querycarts = "select * from `cart` where u_id=$userid";
                                        $stmtfcarts=$connect->myconnections()->prepare($querycarts);
                                        $stmtfcarts->execute();
                                        $countcarts = $stmtfcarts->rowCount();
                                        if ($countcart >=1) {
                                        while ($rowfcarts   = $stmtfcarts->fetch(PDO::FETCH_ASSOC)) {
                                        $idproducts  =  $rowfcarts["p_id"]; 
                                        $querycpfos = "select * from `materiel` where id=$idproducts";
                                        $stmtfcpfos =$connect->myconnections()->prepare($querycpfos);
                                        $stmtfcpfos->execute();
                                        $countfcpfos = $stmtfcpfo->rowCount();
                                        $rowfcpos   = $stmtfcpfos->fetch(PDO::FETCH_ASSOC);
        
                                        ?>
										<tr>
											<td class="product-col">
												<div class="product">
													<figure class="product-media">
														<a href="#">
															<img src="pimage/<?php echo $rowfcpos["image1"]; ?>" alt="Product image">
														</a>
													</figure>

													<h3 class="product-title">
														<a href="#"><?php echo $rowfcpos["title"]; ?></a>
													</h3><!-- End .product-title -->
												</div><!-- End .product -->
											</td>
											<td class="price-col"><?php echo $rowfcpos["prix"]; ?> DH</td>
											<td class="quantity-col">

                                            </td>
											<td class="total-col"><?php echo $rowfcpos["prix"]; ?> DH</td>
											<td class="remove-col"><a href="removecart.php?removec=<?php echo $rowfcpos["id"]; ?>" class="btn-remove"><i class="icon-close"></i></a></td>
										</tr>
										<?php
                                                    }
                                                }else{
                                                    echo "<h3>Le chariot est vide</h3>";
                                                }
                                            }
                                        ?>
									</tbody>
								</table><!-- End .table table-wishlist -->


	                		</div><!-- End .col-lg-9 -->
	                		<aside class="col-lg-3">
	                			<div class="summary summary-cart">
	                				<h3 class="summary-title">Cart Total</h3><!-- End .summary-title -->

	                				<table class="table table-summary">
	                					<tbody>
	                						<tr class="summary-subtotal">
	                							<td>Total:</td>
	                							<td><?php 
                                                if (!empty($userid) && !empty($login)) { 
                                                    if ($countcart >=1) {
                                                
                                                    echo round($rowsumpr['sumprice'],2);


                                                }else{
                                                    echo '0';

                                                }
                                                 }else{
                                                    echo "0";
                                                } ?> DH</td>
	                						</tr><!-- End .summary-subtotal -->
	                						<tr class="summary-shipping">
	                							<td>Shipping:</td>
	                							<td>&nbsp;</td>
	                						</tr>



	                						<tr class="summary-total">
	                							<td>Total:</td>
	                							<td><?php 
                                                if (!empty($userid) && !empty($login)) { 
                                                    if ($countcart >=1) {
                                                    echo round($rowsumpr['sumprice'],2);

                                                }else{
                                                    echo '0';

                                                }
                                              }else{
                                                  echo "0";
                                              }  ?> DH</td>
	                						</tr><!-- End .summary-total -->
	                					</tbody>
	                				</table><!-- End .table table-summary -->

	                				<a href="checkout.php" class="btn btn-outline-primary-2 btn-order btn-block">PASSER À LA CAISSE</a>
	                			</div><!-- End .summary -->

		            			<a href="category.php" class="btn btn-outline-dark-2 btn-block mb-3"><span>CONTINUER VOS ACHATS</span><i class="icon-refresh"></i></a>
	                		</aside><!-- End .col-lg-3 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .cart -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->


        <footer class="footer">
            <div class="cta bg-image bg-dark pt-4 pb-5 mb-0" style="background-image: url(assets/images/demos/demo-4/bg-5.jpg);">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-sm-10 col-md-8 col-lg-6">
                            <div class="cta-heading text-center">
                                <h3 class="cta-title text-white">Get The Latest Deals</h3><!-- End .cta-title -->
                                <p class="cta-desc text-white">and receive <span class="font-weight-normal">$20 coupon</span> for first shopping</p><!-- End .cta-desc -->
                            </div><!-- End .text-center -->
                        
                            <form action="#">
                                <div class="input-group input-group-round">
                                    <input type="email" class="form-control form-control-white" placeholder="Enter your Email Address" aria-label="Email Adress" required>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit"><span>Subscribe</span><i class="icon-long-arrow-right"></i></button>
                                    </div><!-- .End .input-group-append -->
                                </div><!-- .End .input-group -->
                            </form>
                        </div><!-- End .col-sm-10 col-md-8 col-lg-6 -->
                    </div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .cta -->
        	<div class="footer-middle">
	            <div class="container">
	            	<div class="row">
	            		<div class="col-sm-6 col-lg-3">
                            <div style="clear: both;"><h3 style="float: left;color: #69b4ff;">MAROC</h3><h3 style="float: left;">PC</h3></div>

	            			<div style="clear: both;" class="widget widget-about">
	            				<p>Retrouvez les produits Electroménager, TV, Hifi, Multimédia, audio et jeux vidéo au Maroc. Les meilleurs prix dans nos magasins et en ligne.</p>

	            				<div class="widget-call">
                                    <i class="icon-phone"></i>
                                    Vous avez une question? Appelez-nous 24h / 24
                                    <a href="tel:#">+112 6123 456 789</a>         
                                </div><!-- End .widget-call -->
	            			</div><!-- End .widget about-widget -->
	            		</div><!-- End .col-sm-6 col-lg-3 -->

	            		<div class="col-sm-6 col-lg-3">
	            			<div class="widget">
	            				<h4 class="widget-title">Liens utiles</h4><!-- End .widget-title -->

	            				<ul class="widget-list">
	            					<li><a href="about.php">À propos de Maroc pc</a></li>
                                    <li><a href="#">Nos services</a></li>
	            					<li><a href="#">Comment acheter sur Maroc pc</a></li>
	            					<li><a href="contact.php">Contactez-nous</a></li>
	            				</ul><!-- End .widget-list -->
	            			</div><!-- End .widget -->
	            		</div><!-- End .col-sm-6 col-lg-3 -->

	            		<div class="col-sm-6 col-lg-3">
	            			<div class="widget">
	            				<h4 class="widget-title">Service Clients</h4><!-- End .widget-title -->

	            				<ul class="widget-list">
                                <li> <a href="#"> Modes de paiement </a> </li>
                                <li> <a href="#"> Garantie de remboursement! </a> </li>
                                <li> <a href="#"> Retours </a> </li>
                                <li> <a href="#"> Livraison </a> </li>
                                <li> <a href="#"> Conditions générales </a> </li>
                                <li> <a href="#"> Politique de confidentialité </a> </li>
	            				</ul><!-- End .widget-list -->
	            			</div><!-- End .widget -->
	            		</div><!-- End .col-sm-6 col-lg-3 -->

	            		<div class="col-sm-6 col-lg-3">
	            			<div class="widget">
	            				<h4 class="widget-title">Mon compte</h4><!-- End .widget-title -->

	            				<ul class="widget-list">
                                <li> 
                                <?php
                                
                                if (!empty($userid) && !empty($login)) {
                                echo '<a href="logout.php">Se déconnecter</a></li>';

                                }else{
                           
                            ?>    
                            <a href="login.php">Connexion</a></li>
                                <?php 
                             }
                             ?>
                            </li>
                                <li> <a href="cart.php"> Afficher le panier </a> </li>
                                <li> <a href="#"> Ma liste de souhaits </a> </li>
                                <li> <a href="#"> Suivre ma commande </a> </li>
                                <li> <a href="#"> Aide </a> </li>
	            				</ul><!-- End .widget-list -->
	            			</div><!-- End .widget -->
	            		</div><!-- End .col-sm-6 col-lg-3 -->
	            	</div><!-- End .row -->
	            </div><!-- End .container -->
	        </div><!-- End .footer-middle -->

	        <div class="footer-bottom">
	        	<div class="container">
	        		<p class="footer-copyright">Copyright © 2021 MAROC PC store. All Rights Reserved.</p><!-- End .footer-copyright -->
	        		<figure class="footer-payments">
	        			<img src="assets/images/payments.png" alt="Payment methods" width="272" height="20">
	        		</figure><!-- End .footer-payments -->
	        	</div><!-- End .container -->
	        </div><!-- End .footer-bottom -->
        </footer><!-- End .footer -->
    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->


    <!-- Plugins JS File -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.hoverIntent.min.js"></script>
    <script src="assets/js/jquery.waypoints.min.js"></script>
    <script src="assets/js/superfish.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/bootstrap-input-spinner.js"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>


<!-- molla/cart.html  22 Nov 2019 09:55:06 GMT -->
</html>