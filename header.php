<?php include 'ini.inc.php';?>

<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> 
<html> <!--<![endif]-->
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="description" content="Bingo One page parallax responsive HTML Template ">
  
  <meta name="author" content="Themefisher.com">

  <title>JIANKUN INTERNATIONAL BERHAD</title>

<!-- Mobile Specific Meta
  ================================================== -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="img/icon/jki_fav.png" />
  
  <!-- CSS
  ================================================== -->
  <!-- Themefisher Icon font -->
  <link rel="stylesheet" href="plugins/themefisher-font/style.css">
  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">
  <!-- Lightbox.min css -->
  <link rel="stylesheet" href="plugins/lightbox2/dist/css/lightbox.min.css">
  <!-- animation css -->
  <link rel="stylesheet" href="plugins/animate/animate.css">
  <!-- Slick Carousel -->
  <link rel="stylesheet" href="plugins/slick/slick.css">
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="css/style.css">  
  <!-- Custome Stylesheet -->
  <link rel="stylesheet" href="css/custom.css"> 
  <link rel="stylesheet" href="font/stylesheet.css">
  <link href="css/venobox/venobox.css" rel="stylesheet">
  <?php include 'google_analytic_corp.php';?>
  <?php include 'google_analytic_ir.php';?>

</head>

<body id="body">

 <!--
  Start Preloader
  ==================================== -->
  <div id="preloader">
    <div class='preloader'>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div> 
  <!--
  End Preloader
  ==================================== -->


  

<!--
Fixed Navigation
==================================== -->
<header class="navigation fixed-top">
  <div class="container">
    <!-- main nav -->
    <nav class="navbar navbar-expand-lg navbar-light">
      <!-- logo -->
      <a class="navbar-brand logo" href="<?=$co_link?>index.php" target="_parent">
<!--         <img class="logo-default" src="img/icon/JKI-logo.png" alt="logo"/> -->
        <img class="logo-white" src="img/icon//JKI-logo.png" alt="logo"/>
      </a>
      <img class="logo-default" src="img/icon//JKI-logo.png" alt="logo"/>
      <!-- /logo -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
        aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navigation">
        <ul class="navbar-nav ml-auto text-center">
          
          <li class="nav-item">
            <a class="nav-link" href="<?=$co_link?>index.php" target="_parent">Home</a>
          </li>
          
          <li class="nav-item dropdown" id="myDropdown">
		      <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">About Us  </a>
		      <ul class="dropdown-menu">
		        <li> <a class="dropdown-item" href="<?=$co_link?>overview.php" target="_parent">Overview</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>philosophy.php" target="_parent">Philosophy</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>bod.php" target="_parent">Board of Directors</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>corporate-structure.php" target="_parent">Corporate Structure</a></li>
		      </ul>
		   </li>
		   
		   <li class="nav-item dropdown" id="myDropdown">
		      <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Our Project</a>
		      <ul class="dropdown-menu">
		      	<li> <a class="dropdown-item" href="<?=$co_link?>property-development.php" target="_parent">Property Development</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>completed-project.php" target="_parent">Completed Projects</a></li>
		      </ul>
		    </li>
		    
		    <li class="nav-item dropdown" id="myDropdown1">
		      <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Investor Relations </a>
		      <ul class="dropdown-menu multi-collapse">
		      	<li> <a class="dropdown-item" href="<?=$ir_link?>ir-home.php" target="_parent">IR Home</a></li>
		        <li> <a class="dropdownleft-toggle dropdown-item" href="#" data-toggle="dropdown" data-target=".multi-collapse" aria-controls="myDropdown1"> Financial Reports </a>
		          <ul class="submenu dropdown-menu multi-collapse">
		            <li><a class="dropdown-item" href="<?=$ir_link?>annual-report.php" target="_parent">Annual Reports</a></li>
		            <li><a class="dropdown-item" href="<?=$ir_link?>quarterly-report.php" target="_parent">Quarterly Reports</a></li>
		            <li><a class="dropdown-item" href="<?=$ir_link?>agm.php" target="_parent">Annual General Meetings</a></li>
		          </ul>
		        </li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>financial-calendar.php" target="_parent">Financial Calendar</a></li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>announcement.php" target="_parent">Bursa Announcements</a></li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>stock-info.php" target="_parent">Stock Information</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>corporate-governance.php" target="_parent">Corporate Governance</a></li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>newsroom.php" target="_parent">Newsroom</a></li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>ir-contact.php" target="_parent">IR Contact</a></li>
		        <li> <a class="dropdown-item" href="<?=$ir_link?>email.php" target="_parent">Email Alert</a></li>
		      </ul>
		    </li>
		  <li class="nav-item dropdown" id="myDropdown">
		      <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Contact Us  </a>
		      <ul class="dropdown-menu">
		        <li> <a class="dropdown-item" href="<?=$co_link?>contact-us.php" target="_parent">Contact Information</a></li>
		        <li> <a class="dropdown-item" href="<?=$co_link?>career.php" target="_parent">Our Career</a></li>
		      </ul>
		    </li>
        </ul>
      </div>
    </nav>
    <!-- /main nav -->
  </div>
</header>
<!--
End Fixed Navigation
==================================== -->