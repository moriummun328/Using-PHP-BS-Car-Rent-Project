<?php
// =========================
// HEADER.PHP
// =========================

// DB connection included in main file (index.php, etc.)
// session_start() should already be called in main file

// ১. Contact Info Query
$hdr_contact_sql = "SELECT EmailId, ContactNo FROM tblcontactusinfo";
$hdr_contact_query = $dbh->prepare($hdr_contact_sql);
$hdr_contact_query->execute();
$hdr_contact_results = $hdr_contact_query->fetchAll(PDO::FETCH_OBJ);

$email = '';
$contactno = '';
if(!empty($hdr_contact_results)){
    $email = $hdr_contact_results[0]->EmailId;
    $contactno = $hdr_contact_results[0]->ContactNo;
}

// ২. User Info Query (if logged in)
$hdr_user_fullname = '';
if(isset($_SESSION['login']) && !empty($_SESSION['login'])){
    $hdr_user_sql ="SELECT FullName FROM tblusers WHERE EmailId=:email";
    $hdr_user_query= $dbh->prepare($hdr_user_sql);
    $hdr_user_query->bindParam(':email', $_SESSION['login'], PDO::PARAM_STR);
    $hdr_user_query->execute();
    $hdr_user_results = $hdr_user_query->fetchAll(PDO::FETCH_OBJ);
    if(!empty($hdr_user_results)){
        $hdr_user_fullname = $hdr_user_results[0]->FullName;
    }
}
?>

<header>
  <div class="default-header">
    <div class="container">
      <div class="row">
        <!-- Logo -->
        <div class="col-sm-3 col-md-2">
          <div class="logo"> 
            <a href="index.php"><img src="assets/images/logo.png" alt="Logo"/></a> 
          </div>
        </div>
        <!-- Header Info -->
        <div class="col-sm-9 col-md-10">
          <div class="header_info">

            <!-- Email -->
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-envelope" aria-hidden="true"></i> </div>
              <p class="uppercase_text">For Support Mail us : </p>
              <a href="mailto:<?php echo htmlentities($email);?>"><?php echo htmlentities($email);?></a> 
            </div>

            <!-- Contact -->
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-phone" aria-hidden="true"></i> </div>
              <p class="uppercase_text">Service Helpline Call Us: </p>
              <a href="tel:<?php echo htmlentities($contactno);?>"><?php echo htmlentities($contactno);?></a> 
            </div>

            <!-- Login/Register -->
            <?php if(strlen($_SESSION['login'])==0) { ?>
              <div class="login_btn"> 
                <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal">Login / Register</a>
              </div>
            <?php } else { ?>
              <div class="login_welcome">
                Welcome, <?php echo htmlentities($hdr_user_fullname); ?>
              </div>
            <?php } ?>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container-fluid">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button"> 
          <span class="sr-only">Toggle navigation</span> 
          <span class="icon-bar"></span> 
          <span class="icon-bar"></span> 
          <span class="icon-bar"></span> 
        </button>
      </div>

      <div class="header_wrap">
        <div class="user_login">
          <ul>
            <?php if(isset($_SESSION['login']) && !empty($_SESSION['login'])) { ?>
            <li class="dropdown"> 
              <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="display:inline-flex; align-items:center;">
  <i class="fa fa-user-circle mr-1" aria-hidden="true"></i> 
  <span style="max-width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:inline-block; vertical-align:middle;">
    <?php echo htmlentities($hdr_user_fullname); ?>
  </span>
  <i class="fa fa-angle-down ml-1" aria-hidden="true"></i>
</a>

              <ul class="dropdown-menu">
                <li><a href="profile.php">My Profile</a></li>
                <li><a href="logout.php">Sign Out</a></li>
              </ul>
            </li>
            <?php } ?>
          </ul>
        </div>

        <!-- Header Search -->
        <div class="header_search">
          <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search.php" method="post" id="header-search-form">
            <input type="text" placeholder="Search..." name="searchdata" class="form-control" required="true">
            <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
          </form>
        </div>
      </div>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navigation">
        <ul class="nav navbar-nav">
          <li><a href="index.php">Home</a></li>
          <li><a href="page.php?type=aboutus">About Us</a></li>
          <li><a href="car-listing.php">Car Listing</a></li>
          <li><a href="show_packeg.php">Show Package</a></li>
          <li><a href="page.php?type=faqs">FAQs</a></li>
          <li><a href="testimonial.php">Public Review</a></li>
          <li><a href="contact-us.php">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>
