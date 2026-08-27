<?php 
if(isset($_POST['submit'])){
    $too = "care@gradesrescue.com";
    $fr = $_POST['email']; 
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subj = "Form submission";
    $subj2 = "Grades Rescue Contact Form Submission";
    $mesge = " Name : " .$name . "\n Email : " .$email . "\n Phone Number :  " .$phone . "\n  Wrote the following : " . $_POST['message'];
    $mesge2 = "copy of your message " . $name . "\n\n" . $_POST['message'];
    $haders = "From:" . $fr;
    $haders2 = "From:" . $too;
    mail($too,$subj,$mesge,$haders);
    mail($fr,$subj2,$mesge2,$haders2); 
	 header('location:?success#ncontact'); die;
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GradesRescue has been successfully providing editing and proofreading services for 2 years now. We offer professional services at competitive rates with discounts.  ">
    <meta name="keywords" content="Online editors, online proofreaders, editing, proofreading, expert editors    ">
    <meta name="author" content="John Doe">
    <title><?=$page_title?></title>

    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <!-- Animation CSS -->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!-- Latest Bootstrap min CSS -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,700,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">
    <!-- Icon Font CSS -->
    <link rel="stylesheet" href="assets/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <!--- owl carousel CSS-->
    <link rel="stylesheet" href="assets/owlcarousel/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/owlcarousel/css/owl.theme.css">
    <link rel="stylesheet" href="assets/owlcarousel/css/owl.theme.default.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/css/fonts.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" id="layoutstyle" href="assets/color/theme.css">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.css'>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body id="home">
    <!-- LOADER -->
<!--
    <div id="preloader">
        <span class="spinner"></span>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>
-->
    <!-- END LOADER -->
    <div class="modal fade lr_popup" id="Login" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <div class="row no-gutters">
                        <div class="col-lg-5">
                            <div class="h-100 background_bg radius_ltlb_5" data-img-src="assets/images/login_img.jpg"></div>
                        </div>
                        <div class="col-lg-7">
                            <div class="padding_eight_all">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="login-tab1" data-toggle="tab" href="#login" role="tab" aria-controls="login" aria-selected="true">Login</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="signup-tab1" data-toggle="tab" href="#signup" role="tab" aria-controls="signup" aria-selected="false">Sign Up</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="login" role="tabpanel">
                                        <div class="heading_s1 mb-3">
                                            <h4>Login</h4>
                                        </div>
                                        <form method="post" class="login form_style2">
                                            <div class="form-group">
                                                <input type="text" required="" class="form-control" name="email" placeholder="Email">
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control" required="" type="password" name="password" placeholder="Password">
                                            </div>
                                            <div class="login_footer form-group">
                                                <a href="#">Lost your password?</a>
                                                <div class="chek-form mb-3">
                                                    <div class="custome-checkbox">
                                                        <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3" value="">
                                                        <label class="form-check-label" for="exampleCheckbox3">Remember me</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-default btn-block rounded-0" name="login">Log in</button>
                                            </div>
                                        </form>
                                        <div class="different_login">
                                            <span> or</span>
                                        </div>
                                        <ul class="btn-login list_none text-center">
                                            <li><a href="#" class="btn btn-facebook rounded-0"><i class="ion-social-facebook"></i>Facebook</a></li>
                                            <li><a href="#" class="btn btn-google rounded-0"><i class="ion-social-googleplus"></i>Google</a></li>
                                        </ul>
                                    </div>
                                    <div class="tab-pane fade" id="signup" role="tabpanel">
                                        <div class="heading_s1 mb-3">
                                            <h4>Sign Up</h4>
                                        </div>
                                        <form method="post" class="login form_style2">
                                            <div class="form-group">
                                                <input type="text" required="" class="form-control" name="username" placeholder="Username">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" required="" class="form-control" name="email" placeholder="Email">
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control" required="" type="password" name="password" placeholder="Password">
                                            </div>
                                            <div class="form-group">
                                                <input class="form-control" required="" type="password" name="cpassword" placeholder="Confirm Password">
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-default btn-block rounded-0" name="login">Sign Up</button>
                                            </div>
                                        </form>
                                        <div class="different_login">
                                            <span> or</span>
                                        </div>
                                        <ul class="btn-login list_none text-center">
                                            <li><a href="#" class="btn btn-facebook rounded-0"><i class="ion-social-facebook"></i>Facebook</a></li>
                                            <li><a href="#" class="btn btn-google rounded-0"><i class="ion-social-googleplus"></i>Google</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- START HEADER -->
    <header class="header_wrap dark_skin">
        <div class="top-header bg_blue_dark2 light_skin">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <ul class="contact_detail list_none text-center text-md-left">
                           <li>
                                <a href="https://www.facebook.com/GradesRescue-108542407705485" target="_blank"><i class="fa fa-facebook-square"></i></a>
                            </li>
                            <li class="mail-bdr"><a href="mailto:care@gradesrescue.com"><i class="ti-email"></i>care@gradesrescue.com</a></li>
                            
                        </ul>
                    </div>
<!--
                    <div class="col-md-6">
                        <div class="d-flex flex-wrap align-items-center justify-content-md-end justify-content-center mt-2 mt-md-0">
                            <ul class="list_none social_icons social_white text-center text-md-right">
                                <li><a href="#"><i class="ion-social-facebook"></i></a></li>
                            </ul>
                            <ul class="list_none header_list border_list ml-1">
                                  <li><a href="#" data-toggle="modal" data-target="#Login">Login</a></li> 
                            </ul>
                        </div>
                    </div>
-->
                </div>
            </div>
        </div>
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand" href="./">
                    <img class="logo_light" src="assets/images/logo_white.png" alt="logo" />
                    <img class="logo_dark" src="assets/images/logo_dark.png" alt="logo" />
                    <img class="logo_default" src="assets/images/logo_dark.png" alt="logo" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> <span class="ion-android-menu"></span> </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto">
                        <li class="custome_hover-btn">
                            <a class="nav-link hover_inn" href="index.php">Home</a>
                        </li>
                        <li class="custome_hover-btn">
                            <a class="nav-link hover_inn" href="./#services">Services</a>
                        </li>
                        <li class="custome_hover-btn">
                            <a class="nav-link hover_inn" href="./#benefits">Benefits</a>
                        </li>
                        <li class="custome_hover-btn">
                            <a class="nav-link hover_inn" href="./#features">Features</a>
                        </li>
                        <li class="custome_hover-btn">
                            <a class="nav-link hover_inn" href="./#testimonials">Testimonials</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav attr-nav align-items-center nav-contact-btn">
                    <li><a href="./#ncontact" class="btn btn-default btn-sm rounded-0 button button5">Contact Us</a></li>
                </ul>
                </div>
                
            </nav>
        </div>
    </header>
    <!-- END HEADER -->