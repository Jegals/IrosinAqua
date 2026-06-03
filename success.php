<?php 
include 'db.php';

/* 1. Get the reference code from the URL (Gawin natin ito bago ang header para malinis) */
$ref = isset($_GET['ref']) ? mysqli_real_escape_string($conn, $_GET['ref']) : '';

/* 2. Fetch booking details from the database */
$data = null;
if ($ref != '') {
    $query = "SELECT * FROM bookings WHERE reference_code = '$ref'";
    $result = $conn->query($query);
    if ($result) {
        $data = $result->fetch_assoc();
    }
}

// header
?> 



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Seaplace Hotel - Gallery</title>
	
	<link rel="icon" href="img/favicon.png" type="image/png">
  	<link rel="stylesheet" href="vendors/bootstrap/bootstrap.min.css">
  	<link rel="stylesheet" href="vendors/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="vendors/themify-icons/themify-icons.css">
	<link rel="stylesheet" href="vendors/linericon/style.css">
	<link rel="stylesheet" href="vendors/magnefic-popup/magnific-popup.css">
  	<link rel="stylesheet" href="vendors/nice-select/nice-select.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">	

	<link rel="stylesheet" href="css/style.css">
</head>
<body>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>

    :root {
    --sun-glint: #FFFAFC;     /* Background / Card Body */
    --rocky-cliff: #C8B0A2;   /* Earthy accents / Secondary Borders */
    --diving-rock: #726E61;   /* Subtitles / Muted text */
    --seafoam-green: #3E7671; /* Icons / Hover states */
    --italian-ocean: #065A66; /* Main Header / Primary Buttons / Active states */
}
    @media print {
        nav, .header_area, footer, .footer_area, .no-print, .btn, .back-home-btn {
            display: none !important;
        }
        .ref-box {
            background-color: #1a202c !important;
            color: white !important;
            -webkit-print-color-adjust: exact; /* Force color sa Chrome/Edge */
            print-color-adjust: exact;
            border: 2px solid #000;
            }   
        }
        
        body {
            background: white !important;
        }
    .success-section { 
        background-color: #f8fafc; 
        padding-top: 150px !important; 
        padding-bottom: 100px;
        min-height: 100vh; 
    }
    .receipt-card { 
        border-radius: 25px !important; 
        border: 1px solid #eee !important;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1) !important;
        background: white !important;
        padding: 40px !important;
        max-width: 650px;
        margin-top: 50px;
    }
    .ref-box { 
        background: #1a202c !important; 
        color: #fff !important; 
        padding: 15px 30px !important;
        border-radius: 10px !important;
        font-size: 2rem !important;
        font-family: 'Courier New', Courier, monospace !important;
        margin: 20px 0;
        display: inline-block;
    }
    .text-teal { color: #0d9488 !important; }
    .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #eee; }
</style>
	<!-- ================ header section start ================= -->	
	<header class="header_area">
    <div class="header-top">
      <div class="container">
        <div class="d-flex align-items-center">
          <div id="logo">
            <a href="index.html"><img src="img/newimage/Irosin3.png" class="nav-logo" alt="Irosin Aqua Logo"/></a>
          </div>
          <div class="ml-auto d-none d-md-block d-md-flex">
            <div class="media header-top-info">
              <span class="header-top-info__icon"><i class="fa-solid fa-phone"></i></span>
              <div class="media-body">
                <p>Have any question?</p>
                <p><a href="tel:+63 912 345 6789">+63 912 345 6789</a></p>
              </div>
            </div>
            <div class="media header-top-info">
              <span class="header-top-info__icon"><i class="fa-solid fa-envelope"></i></span>
              <div class="media-body">
                <p>Email Support</p>
                <p><a href="info@irosinaqua.com">info@irosinaqua.com</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="main_menu">
      <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
            <ul class="nav navbar-nav menu_nav">
              <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
              <li class="nav-item"><a class="nav-link" href="properties.html">Accomodation</a></li>
              <li class="nav-item active"><a class="nav-link" href="gallery.html">Gallery</a></li>
              <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
			  <li class="nav-item"><a class="nav-link" href="booking.php">Book Now</a></li>
            </ul>
          </div>

          <ul class="social-icons ml-auto">
            <li><a href="https://web.facebook.com/sanbenon?_rdc=1&_rdr#"><i class="fab fa-facebook-f"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
          </ul>
        </div>
      </nav>
    </div>
	</header>
	<!-- ================ header section end ================= -->	


<section class="success-section">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-7">

        
        <?php if ($data): ?>
            <div class="receipt-card">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h2 class="fw-bold mt-3">Booking Confirmed!</h2>
                <p class="text-muted">We're getting the pools ready for your arrival.</p>
                
                <div class="ref-box">
                    <?php echo $data['reference_code']; ?>
                </div>

<div class="text-start mt-4">
    <h5 class="fw-bold mb-3">Booking Details</h5>
    
    <div class="detail-row">
        <span>Guest Name</span>
        <strong><?php echo $data['guest_name']; ?></strong>
    </div>

    <div class="detail-row">
        <span>Stay Type</span>
        <strong><?php echo $data['stay_type']; ?></strong>
    </div>

    <?php if ($data['stay_type'] === 'Overnight'): ?>
        <div class="detail-row">
            <span>Check-in Date</span>
            <strong><?php echo date("M d, Y", strtotime($data['check_in_date'])); ?></strong>
        </div>
        <div class="detail-row">
            <span>Check-out Date</span>
            <strong><?php echo date("M d, Y", strtotime($data['check_out_date'])); ?></strong>
        </div>
    <?php else: ?>
        <div class="detail-row">
            <span>Stay Date</span>
            <strong><?php echo date("M d, Y", strtotime($data['check_in_date'])); ?></strong>
        </div>
    <?php endif; ?>
    <div class="detail-row">
        <span>Total Guests</span>
        <strong><?php echo ($data['adults_count'] + $data['children_count'] + $data['seniors_count']); ?> Person(s)</strong>
    </div>

    <div class="mt-4 p-3 rounded" style="background: #f0fdfa;">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-teal fw-bold">Amount Paid</span>
            <h3 class="text-teal fw-bold mb-0">₱<?php echo number_format($data['total_price'], 2); ?></h3>
        </div>
    </div>
</div>

                <div class="mt-5 no-print">
                    <button onclick="window.print()" class="btn btn-outline-teal px-4 py-2">
                        <i class="bi bi-printer me-2"></i>Print Receipt</button>
                    <a href="index.html" class="btn btn-teal px-4 py-2 text-white" style="background:#0d9488;">
                        Back to Home</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger mt-5">
                <h3>Booking Not Found</h3>
                <p>Invalid reference code. Please check your confirmation link.</p>
                <a href="index.html" class="btn btn-primary">Go Back</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ================ start footer Area ================= -->
  <footer class="footer-area section-gap">
		<div class="container">
			<div class="row">
				<div class="col-xl-2 col-sm-6 mb-4 mb-xl-0 single-footer-widget">
					<h4>Quick Links</h4>
					<ul>
						<li><a href="index.html">Home</a></li>
						<li><a href="about.html">About Us</a></li>
						<li><a href="properties.html">Accomodation</a></li>
                        <li><a href="gallery.html">Gallery</a></li>
						<li><a href="contact.html">Contact</a></li>
						<li><a href="booking.php">Book Now</a></li>
					</ul>
				</div>
				<div class="col-xl-2 col-sm-6 mb-4 mb-xl-0 single-footer-widget">
					<h4>Features</h4>
					<ul>
						<li><a href="#">Natural Hot Springs</a></li>
						<li><a href="#">Bamboo Cottages</a></li>
						<li><a href="#">Picnic Grounds</a></li>
						<li><a href="#">Kiddie Pool</a></li>
					</ul>
				</div>
				<div class="col-xl-2 col-sm-6 mb-4 mb-xl-0 single-footer-widget">
					<h4>Resources</h4>
					<ul>
						<li><a href="#">Irosin Aqua, Sorsogon, Philippines</a></li>
						<li><a href="#">+63 912 345 6789</a></li>
						<li><a href="#">info@irosinaqua.com</a></li>
					</ul>
				</div>
				<div class="col-xl-4 col-md-8 mb-4 mb-xl-0 single-footer-widget">
					<div class="form-wrap" id="mc_embed_signup">
							<div style="position: absolute; left: -5000px;">
								<input name="b_36c4fd991d266f23781ded980_aefe40901a" tabindex="-1" value="" type="text">
							</div>

							<div class="info"></div>
						</form>
					</div>
				</div>
			</div>
			<div class="footer-bottom row align-items-center text-center text-lg-left">
				<p class="footer-text m-0 col-lg-8 col-md-12"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | Irosin Aqua Hot Spring Resort
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
				<div class="col-lg-4 col-md-12 text-center text-lg-right footer-social">
					<a href="https://web.facebook.com/sanbenon?_rdc=1&_rdr#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
					<a href="#"><i class="fab fa-twitter"></i></a>
				</div>
			</div>
		</div>
	</footer>
  <!-- ================ End footer Area ================= -->



  <script src="vendors/jquery/jquery-3.2.1.min.js"></script>
  <script src="vendors/bootstrap/bootstrap.bundle.min.js"></script>
  <script src="vendors/magnefic-popup/jquery.magnific-popup.min.js"></script>
  <script src="vendors/owl-carousel/owl.carousel.min.js"></script>
	<script src="vendors/easing.min.js"></script>
  <script src="vendors/superfish.min.js"></script>
  <script src="vendors/nice-select/jquery.nice-select.min.js"></script>
  <script src="vendors/jquery.ajaxchimp.min.js"></script>
  <script src="vendors/mail-script.js"></script>
  <script src="js/main.js"></script>
</body>
</html>