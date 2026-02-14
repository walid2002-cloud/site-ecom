<?php
ob_start();
include "dbs.php";

$userid=isset($_COOKIE["u_id"]);
$login=isset($_COOKIE["u_login"]);


    $id=$connect->myconnections()->quote(stripslashes(htmlspecialchars($_GET["proid"],ENT_QUOTES,"UTF-8")));

$querycp = "select * from `catogories`";
$stmtfcp =$connect->myconnections()->prepare($querycp);
$stmtfcp->execute();
$countfcp = $stmtfcp->rowCount();

$querycpf = "select * from `materiel` where id=$id";
$stmtfcpf =$connect->myconnections()->prepare($querycpf);
$stmtfcpf->execute();
$countfcpf = $stmtfcpf->rowCount();
$rowfcpf = $stmtfcpf->fetch(PDO::FETCH_ASSOC);

           
$queryprod = "select * from `materiel` order by id  asc limit 10";
$stmtprod =$connect->myconnections()->prepare($queryprod);
$stmtprod->execute();
$countprod = $stmtprod->rowCount();
$rowprod = $stmtprod->fetch(PDO::FETCH_ASSOC);

if ($countfcpf >=1) {
    # code...

?>
<html lang="en"><head>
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
                            <h3  style="float: left;color: #69b4ff;">MAROC</h3><h3 style="float: left;">PC</h3>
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
                                    <a href="cart.php" class="btn btn-primary">Voir le panier</a>
                                    <a href="checkout.php" class="btn btn-outline-primary-2"><span>Vérifier</span><i class="icon-long-arrow-right"></i></a>
                                </div><!-- End .dropdown-cart-total -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .cart-dropdown -->
                    </div><!-- End .header-right -->
                </div><!-- End .container -->
            </div><!-- End .header-middle -->

            <div class="header-bottom sticky-header">
                <div class="container">
                    <div class="header-left">
                        <div class="dropdown category-dropdown">
                            <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static" title="Browse Categories">
                                Browse Categories <i class="icon-angle-down"></i>
                            </a>

                            <div class="dropdown-menu">
                                <nav class="side-nav">
                                    <ul class="menu-vertical sf-arrows">
                                        <li class="item-lead"><a href="#">Daily offers</a></li>
                                        <li class="item-lead"><a href="#">Gift Ideas</a></li>
                                        <?php
                                        while ($rowfcp   = $stmtfcp->fetch(PDO::FETCH_ASSOC)) {
                                            # code...
                                        ?>
                                        <li><a href="category.php"><?php echo $rowfcp["c_name"]; ?></a></li>
                                        <?php 
                                        }
                                        ?>
                                    </ul><!-- End .menu-vertical -->
                                </nav><!-- End .side-nav -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .category-dropdown -->
                    </div><!-- End .header-left -->

                    <div class="header-center">
                        <nav class="main-nav">
                            <ul class="menu sf-arrows">
                                <li >
                                    <a href="index.php" class="sf-with-ul">ACCEIL</a>

                                </li>
                                <li class="megamenu-container active">
                                    <a href="category.php" class="sf-with-ul">Boutique</a>
                                </li>
                                <li>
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
            </div><!-- End .header-bottom -->
        </header><!-- End .header -->
    <main class="main">
        <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
            <div class="container d-flex align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">ACCEIL</a></li>
                    <li class="breadcrumb-item"><a href="#">PRODUIT</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Default</li>
                </ol>

            </div><!-- End .container -->
        </nav><!-- End .breadcrumb-nav -->

        <div class="page-content">
            <div class="container">
                <div class="product-details-top">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="product-gallery product-gallery-vertical">
                                <div class="row">
                                    <figure class="product-main-image">
                                        <img id="product-zoom" src="pimage/<?php echo $rowfcpf["image1"]; ?>" data-zoom-image="pimage/<?php echo $rowfcpf["image1"]; ?>" alt="product image">

                                        <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                            <i class="icon-arrows"></i>
                                        </a>
                                    </figure><!-- End .product-main-image -->

                                    <div id="product-zoom-gallery" class="product-image-gallery">
                                        <a class="product-gallery-item active" href="#" data-image="pimage/<?php echo $rowfcpf["image2"]; ?>" data-zoom-image="pimage/<?php echo $rowfcpf["image2"]; ?>">
                                            <img src="pimage/<?php echo $rowfcpf["image2"]; ?>" alt="product side">
                                        </a>

                                        <a class="product-gallery-item" href="#" data-image="pimage/<?php echo $rowfcpf["image3"]; ?>" data-zoom-image="pimage/<?php echo $rowfcpf["image3"]; ?>">
                                            <img src="pimage/<?php echo $rowfcpf["image3"]; ?>" alt="product cross">
                                        </a>

                                        <a class="product-gallery-item" href="#" data-image="pimage/<?php echo $rowfcpf["image4"]; ?>" data-zoom-image="pimage/<?php echo $rowfcpf["image4"]; ?>">
                                            <img src="pimage/<?php echo $rowfcpf["image4"]; ?>" alt="product with model">
                                        </a>

                                        <a class="product-gallery-item" href="#" data-image="pimage/<?php echo $rowfcpf["image5"]; ?>" data-zoom-image="pimage/<?php echo $rowfcpf["image5"]; ?>">
                                            <img src="pimage/<?php echo $rowfcpf["image5"]; ?>" alt="product back">
                                        </a>
                                    </div><!-- End .product-image-gallery -->
                                </div><!-- End .row -->
                            </div><!-- End .product-gallery -->
                        </div><!-- End .col-md-6 -->

                        <div class="col-md-6">
                            <div class="product-details">
                                <h1 class="product-title"><?php echo $rowfcpf["title"]; ?>
</h1><!-- End .product-title -->

                                <div class="ratings-container">
                                    <div class="ratings">
                                        <div class="ratings-val" style="width: 80%;"></div><!-- End .ratings-val -->
                                    </div><!-- End .ratings -->
                                    <a class="ratings-text" href="#product-review-link" id="review-link">( 2 Reviews )</a>
                                </div><!-- End .rating-container -->

                                <div class="product-price">
                                <?php echo $rowfcpf["prix"]; ?>DH

                                </div><!-- End .product-price -->

                                <div class="product-content">
                                    <p>Sed egestas, ante et vulputate volutpat, eros pede semper est, vitae luctus metus libero eu augue. Morbi purus libero, faucibus adipiscing. Sed lectus. </p>
                                </div><!-- End .product-content -->

 



                                <div class="details-filter-row details-row-size">
                                <br>
                                </div><!-- End .details-filter-row -->

                                <div class="product-details-action">

                                    <?php
                                    $proid=$rowfcpf["id"];
                                    $qup = "select * from `cart` where p_id=$proid";
                                    $stmtr =$connect->myconnections()->prepare($qup);
                                    $stmtr->execute();
                                    $countr = $stmtr->rowCount();
                                    $rowfcpr   = $stmtr->fetch(PDO::FETCH_ASSOC);
                                    if ($countr>=1) {
                                        ?>
                               <a href="checkout.php" class="btn-product btn-cart"><span>Payé</span></a>

                                        <?php }else { ?> 
                                <a href="addproduct.php?add=<?php echo $rowfcpf["id"]; ?>" class="btn-product btn-cart"><span>Ajouter au panier</span></a>
    
                                    <?php } ?>
                               
                                </div><!-- End .product-details-action -->

                                <div class="product-details-footer">
                     

                                    <div class="social-icons social-icons-sm">
                                        <span class="social-label">Share:</span>
                                        <a href="#" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                        <a href="#" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                        <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                        <a href="#" class="social-icon" title="Pinterest" target="_blank"><i class="icon-pinterest"></i></a>
                                    </div>
                                </div><!-- End .product-details-footer -->
                            </div><!-- End .product-details -->
                        </div><!-- End .col-md-6 -->
                    </div><!-- End .row -->
                </div><!-- End .product-details-top -->

                <div class="product-details-tab">
                    <ul class="nav nav-pills justify-content-center" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Description</a>
                        </li>

                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                            <div class="product-desc-content">
                                <h3>Product Information</h3>
                                <?php echo $rowfcpf["description"]; ?>
                            </div><!-- End .product-desc-content -->
                        </div><!-- .End .tab-pane -->

                    </div><!-- End .tab-content -->
                </div><!-- End .product-details-tab -->

                <h2 class="title text-center mb-4">You May Also Like</h2><!-- End .title text-center -->

                <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow owl-loaded owl-drag" data-toggle="owl" data-owl-options="{
                        &quot;nav&quot;: false, 
                        &quot;dots&quot;: true,
                        &quot;margin&quot;: 20,
                        &quot;loop&quot;: false,
                        &quot;responsive&quot;: {
                            &quot;0&quot;: {
                                &quot;items&quot;:1
                            },
                            &quot;480&quot;: {
                                &quot;items&quot;:2
                            },
                            &quot;768&quot;: {
                                &quot;items&quot;:3
                            },
                            &quot;992&quot;: {
                                &quot;items&quot;:4
                            },
                            &quot;1200&quot;: {
                                &quot;items&quot;:4,
                                &quot;nav&quot;: true,
                                &quot;dots&quot;: false
                            }
                        }
                    }">
                    <!-- End .product -->

                    <!-- End .product -->

                    <!-- End .product -->

                    <!-- End .product -->

                    <!-- End .product -->
                <div class="owl-stage-outer">
                <div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all 0s ease 0s; width: 1485px;">
                


                <?php
                    if ($countprod <1) {
                        # code...
                    }else {
                        # code...
                        while ($rowprod = $stmtprod->fetch(PDO::FETCH_ASSOC)) {
                
                ?>
                <div class="owl-item active" style="width: 277px; margin-right: 20px;">
                <div class="product product-7 text-center">
                        <figure class="product-media">
                            <a href="product.php?proid=<?php echo $rowprod["id"];  ?>">
                                <img src="pimage/<?php echo $rowprod["image1"]; ?>" alt="Product image" class="product-image">
                            </a>

                            <div class="product-action-vertical">
                            </div><!-- End .product-action-vertical -->

                            <div class="product-action">
                                <a href="addcart.php?add=<?php echo $rowprod["id"]; ?>" class="btn-product btn-cart"><span>add to cart</span></a>
                            </div><!-- End .product-action -->
                        </figure><!-- End .product-media -->

                        <div class="product-body">
                            <div class="product-cat">
                            </div><!-- End .product-cat -->
                            <h3 class="product-title"><a href="product.php?proid=<?php echo $rowprod["id"];  ?>"><?php echo $rowprod["title"]; ?></a></h3><!-- End .product-title -->
                            <div class="product-price">
                            <?php echo $rowprod["prix"]; ?> DH
                            </div><!-- End .product-price -->
                            <div class="ratings-container">
                                <div class="ratings">
                                    <div class="ratings-val" style="width: 20%;"></div><!-- End .ratings-val -->
                                </div><!-- End .ratings -->
                                <span class="ratings-text">( 2 Reviews )</span>
                            </div><!-- End .rating-container -->

                            <div class="product-nav product-nav-thumbs">
                                <a href="#" class="active">
                                    <img src="pimage/<?php echo $rowprod["image1"]; ?>" alt="product desc">
                                </a>
                                <a href="#">
                                    <img src="pimage/<?php echo $rowprod["image2"]; ?>" alt="product desc">
                                </a>

                                <a href="#">
                                    <img src="pimage/<?php echo $rowprod["image3"]; ?>" alt="product desc">
                                </a>
                            </div><!-- End .product-nav -->
                        </div><!-- End .product-body -->
                    </div>
                </div>
           <?php
           }}
           ?>         





                    
            </div><!-- End .container -->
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
	            					<li><a href="about.html">À propos de Maroc pc</a></li>
                                    <li><a href="#">Nos services</a></li>
	            					<li><a href="#">Comment acheter sur Maroc pc</a></li>
	            					<li><a href="contact.html">Contactez-nous</a></li>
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

<!-- Sticky Bar -->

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
<script src="assets/js/jquery.elevateZoom.min.js"></script>
<script src="assets/js/bootstrap-input-spinner.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<!-- Main JS File -->
<script src="assets/js/main.js"></script>



<!-- molla/product.html  22 Nov 2019 09:55:05 GMT -->
<div class="zoomContainer" style="transform: translateZ(0px); position: absolute; left: 207.312px; top: 232px; height: 457.188px; width: 457.188px;"><div class="zoomWindowContainer" style="width: 400px;"><div style="z-index: 999; overflow: hidden; margin-left: 0px; margin-top: 0px; background-position: -500.264px 0px; width: 457.188px; height: 457.188px; float: left; cursor: crosshair; background-repeat: no-repeat; position: absolute; background-image: url(&quot;assets/images/products/single/1-big.jpg&quot;); top: 0px; left: 0px; display: none;" class="zoomWindow">&nbsp;</div></div></div><div class="zoomContainer" style="-webkit-transform: translateZ(0);position:absolute;left:207.3125px;top:232px;height:457.188px;width:457.188px;"><div class="zoomWindowContainer" style="width: 400px;"><div style="z-index: 999; overflow: hidden; margin-left: 0px; margin-top: 0px; background-position: -742.812px 0px; width: 457.188px; height: 457.188px; float: left; cursor: crosshair; background-repeat: no-repeat; position: absolute; background-image: url(&quot;assets/images/products/single/1-big.jpg&quot;); top: 0px; left: 0px; display: none;" class="zoomWindow">&nbsp;</div></div></div>

</body></html>
<?php
}else {
    header("location:404.php");
}
?>