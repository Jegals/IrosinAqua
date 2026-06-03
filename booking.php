<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Irosin Aqua</title>

	<link rel="icon" href="img/favicon.png" type="image/png">
  <link rel="stylesheet" href="vendors/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="vendors/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="vendors/themify-icons/themify-icons.css">
	<link rel="stylesheet" href="vendors/linericon/style.css">
  <link rel="stylesheet" href="vendors/magnefic-popup/magnific-popup.css">
  <link rel="stylesheet" href="vendors/owl-carousel/owl.theme.default.min.css">
  <link rel="stylesheet" href="vendors/owl-carousel/owl.carousel.min.css">
  <link rel="stylesheet" href="vendors/nice-select/nice-select.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>
	<!-- ================ header section start ================= -->	
	<header class="header_area">
    <div class="header-top">
      <div class="container">
        <div class="d-flex align-items-center">
          <div id="logo">
            <a href="index.html"><img src="img/newimage/Irosin3.png" class="nav-logo" alt="Irosin Aqua Logo"></a>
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
          <!-- Brand and toggle get grouped for better mobile display -->
          <!-- <a class="navbar-brand logo_h" href="index.html"><img src="img/logo.png" alt=""></a> -->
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
              <li class="nav-item"><a class="nav-link" href="gallery.html">Gallery</a></li>
              <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
              <li class="nav-item active"><a class="nav-link" href="booking.php">Book Now</a></li>
            </ul>
          </div>

          <ul class="social-icons ml-auto">
            <li><a href="https://web.facebook.com/sanbenon?_rdc=1&_rdr#"><i class="fab fa-facebook-f"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
          </ul>
        </div>
      </nav>
      
      <!-- <div class="search_input" id="search_input_box">
        <div class="container">
          <form class="d-flex justify-content-between">
            <input type="text" class="form-control" id="search_input" placeholder="Search Here">
            <button type="submit" class="btn"></button>
            <span class="lnr lnr-cross" id="close_search" title="Close Search"></span>
          </form>
        </div>
      </div> -->
    </div>
	</header>
	<!-- ================ header section end ================= -->	

  <!-- ================ middle section start ================= -->

<style>
    :root {
        --sun-glint: #FFFAFC;     /* Background / Card Body */
        --rocky-cliff: #C8B0A2;   /* Earthy accents / Secondary Borders */
        --diving-rock: #726E61;   /* Subtitles / Muted text */
        --seafoam-green: #3E7671; /* Icons / Hover states */
        --italian-ocean: #065A66; /* Main Header / Primary Buttons / Active states */
    }

    /* Page Setup */
    .booking-section { 
        background-color: var(--sun-glint); 
        padding-top: 200px; 
        padding-bottom: 80px; 
        min-height: 100vh;
    }

    /* Booking Cards */
    .booking-card { 
        border: 1px solid var(--rocky-cliff); 
        border-radius: 15px; 
        box-shadow: 0 4px 20px rgba(6, 90, 102, 0.05);
        background: white; 
        margin-bottom: 20px; 
    }

    /* Selection Cards (Swim Time) */
    .btn-check { display: none; } /* Hide radio */

    .swim-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border: 2px solid var(--rocky-cliff);
        border-radius: 12px;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        color: var(--diving-rock);
    }

    /* Hover State */
    .swim-card:hover {
        border-color: var(--seafoam-green);
        color: var(--seafoam-green);
    }

    .swim-card:hover i { transform: scale(1.1); }

    /* Checked/Selected State */
    .btn-check:checked + .swim-card {
        background-color: #f0f9f9;
        border-color: var(--italian-ocean) !important;
        color: var(--italian-ocean) !important;
        border-width: 2px;
    }

    /* Primary Buttons */
    .btn-confirm, .btn-teal {
        background-color: var(--italian-ocean) !important;
        color: white !important;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-weight: bold;
        width: 100%;
        transition: 0.3s;
    }

    .btn-confirm:hover {
        background-color: var(--seafoam-green) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(6, 90, 102, 0.2);
    }

    /* Typography & Spacers */
    .text-teal { color: var(--italian-ocean) !important; }
    
    .sticky-calculator { 
        position: -webkit-sticky; 
        position: sticky; 
        top: 100px; 
        z-index: 10;
    }

    .text-muted { color: var(--diving-rock) !important; }
</style>

<section class="booking-section">
    <div class="container"> 
        <div class="row mb-5">
            <div class="col-12">
                <h1 class="fw-bold text-dark mb-2 mt-4">Experience the Refreshing Flow</h1>
                <p class="text-muted fs-5">Irosin Aqua Hot Springs Resort Reservation</p>
            </div>
        </div>

        <div class="row g-5 align-items-start"> 
            
            <div class="col-lg-8">
                <form action="process_booking.php" method="POST" id="mainBookingForm">
                    
                    <div class="booking-card p-4 mb-4 shadow-sm">
                        <h5 class="fw-bold mb-4 text-teal"><i class="ti-time mr-2"></i>Select Your Swim Time</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="radio" class="btn-check calc-trigger" name="stay_type" id="day" value="Day Swim" checked>
                                <label class="swim-card" for="day">
                                    <i class="bi bi-brightness-high fs-2 mb-2"></i>
                                    <span class="fw-bold">Day Swim</span>
                                    <small>8 AM - 5 PM</small>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check calc-trigger" name="stay_type" id="night" value="Night Swim">
                                <label class="swim-card" for="night">
                                    <i class="bi bi-moon fs-2 mb-2"></i>
                                    <span class="fw-bold">Night Swim</span>
                                    <small>6 PM - 12 AM</small>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check calc-trigger" name="stay_type" id="overnight" value="Overnight">
                                <label class="swim-card" for="overnight">
                                    <i class="bi bi-sunrise fs-2 mb-2"></i>
                                    <span class="d-block fw-bold">Overnight</span>
                                    <small>22-Hour Stay</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="booking-card p-4 h-100 shadow-sm">
                                <h5 class="fw-bold mb-4">Travel Date</h5>
                                <label class="small fw-bold text-muted mb-1">Check-in Date</label>
                                <input type="date" name="check_in_date" id="check_in_date" class="form-control mb-3 calc-trigger" required>
                                
                                <div id="checkout_wrapper" style="display:none;">
                                    <label class="small fw-bold text-muted mb-1">Check-out Date</label>
                                    <input type="date" name="check_out_date" id="check_out_date" class="form-control calc-trigger">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="booking-card p-4 h-100 shadow-sm">
                                <h5 class="fw-bold mb-4">Guests</h5>
                                <div class="row g-2">
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold text-muted">Adults (₱100)</label>
                                        <input type="number" name="adults_count" id="adults" class="form-control calc-trigger" value="1" min="1">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="small fw-bold text-muted">Kids (₱50)</label>
                                        <input type="number" name="children_count" id="kids" class="form-control calc-trigger" value="0" min="0">
                                    </div>
                                    <div class="col-12">
                                        <label class="small fw-bold text-muted">Seniors (₱80)</label>
                                        <input type="number" name="seniors_count" id="seniors" class="form-control calc-trigger" value="0" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="booking-card p-4 mb-4 shadow-sm">
                        <h5 class="fw-bold mb-3">Cottage / Room Selection</h5>
                        <select name="facility_id" id="facility" class="form-select calc-trigger mb-4">
                            <option value="0" data-price="0">No Cottage / Room</option>
                            <option value="1" data-price="500">Bamboo Cottage (₱500)</option>
                            <option value="2" data-price="2500">Family Room (₱2,500)</option>
                            <option value="3" data-price="3500">Deluxe Suite (₱3,500)</option>
                            <option value="4" data-price="1200">Standard Queen (₱1,200)</option>
                            <option value="5" data-price="4500">Poolside Villa (₱4,500)</option>
                            <option value="6" data-price="2000">Barkada Room (₱2,000)</option>
                            <option value="7" data-price="4000">Royal Suite (₱4,000)</option>
                        </select>

                        <h5 class="fw-bold mb-3 border-top pt-4">Guest Information</h5>
                        <div class="row">
                            <div class="col-12 mb-3"><input type="text" name="guest_name" class="form-control" placeholder="Full Name" required></div>
                            <div class="col-md-6 mb-3 mb-md-0"><input type="tel" name="guest_phone" class="form-control" placeholder="Phone Number" required></div>
                            <div class="col-md-6"><input type="email" name="guest_email" class="form-control" placeholder="Email Address" required></div>
                        </div>
                    </div>

                    <input type="hidden" name="total_price" id="total_input">
                </form>
            </div>

            <div class="col-lg-4">
                <div class="sticky-calculator">
                   <div class="booking-card p-4 shadow-lg border-teal">
                      <h4 class="fw-bold mb-4">Instant Price Calculator</h4>
                      
                      <div class="mb-3">
                          <div class="d-flex justify-content-between align-items-center mb-2">
                              <span class="text-dark fw-bold">Entrance Fees</span>
                              <span id="calc_entrance" class="fw-bold">₱0.00</span>
                          </div>
                          
                          <div class="entrance-breakdown ps-3 border-start ms-2">
                              <div class="d-flex justify-content-between small text-muted">
                                  <span>Adults (<span id="brk_adult_qty">0</span>)</span>
                                  <span id="brk_adult_total">₱0.00</span>
                              </div>
                              <div class="d-flex justify-content-between small text-muted">
                                  <span>Kids (<span id="brk_kid_qty">0</span>)</span>
                                  <span id="brk_kid_total">₱0.00</span>
                              </div>
                              <div class="d-flex justify-content-between small text-muted">
                                  <span>Seniors (<span id="brk_senior_qty">0</span>)</span>
                                  <span id="brk_senior_total">₱0.00</span>
                              </div>
                          </div>
                      </div>

                      <div class="d-flex justify-content-between mb-4 mt-3 pt-3 border-top">
                          <span class="text-muted">Facility Rental</span>
                          <span id="calc_facility" class="fw-bold">₱0.00</span>
                      </div>
                      
                      <div class="p-3 bg-light rounded-3 mb-4 border">
                          <span class="small text-muted d-block text-uppercase fw-bold">Total Estimated</span>
                          <h2 class="fw-bold text-teal mb-0" id="calc_total" style="color:#0d9488;">₱0.00</h2>
                      </div>

                        <button type="submit" form="mainBookingForm" class="btn btn-confirm py-3 fs-5 w-100">Confirm Reservation</button>
                        <p class="text-center mt-3 text-muted mb-0" style="font-size: 0.85rem;"><i class="ti-lock me-1"></i> Secure Confirmation</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. RATES (Irosin Aqua Rates)
    const rates = { adult: 100, child: 50, senior: 80 };

    function calculateTotal() {
        try {
            // A. GUEST INPUTS
            const adults = parseInt(document.getElementById('adults').value) || 0;
            const kids = parseInt(document.getElementById('kids').value) || 0;
            const seniors = parseInt(document.getElementById('seniors').value) || 0;
            
            // B. STAY TYPE TOGGLE (Ito ang nawawalang part)
            const stayTypeElement = document.querySelector('input[name="stay_type"]:checked');
            const stayType = stayTypeElement ? stayTypeElement.value : 'Day Swim';
            
            const checkoutWrapper = document.getElementById('checkout_wrapper');
            const checkoutInput = document.getElementById('check_out_date');
            
            let nights = 1;

            if (stayType === 'Overnight') {
                // Ipakita ang Checkout Date
                checkoutWrapper.style.display = 'block';
                checkoutInput.required = true;

                // Compute Nights
                const cin = new Date(document.getElementById('check_in_date').value);
                const cout = new Date(checkoutInput.value);
                
                if (!isNaN(cin) && !isNaN(cout) && cout > cin) {
                    const diffTime = Math.abs(cout - cin);
                    nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                }
            } else {
                // Itago ang Checkout Date
                checkoutWrapper.style.display = 'none';
                checkoutInput.required = false;
                checkoutInput.value = ''; // I-clear ang value para hindi mag-conflict sa DB
                nights = 1;
            }

            // C. FACILITY PRICE
            const facility = document.getElementById('facility');
            const fPrice = parseFloat(facility.options[facility.selectedIndex].getAttribute('data-price')) || 0;

            // D. FINAL MATH
            const adultSub = adults * rates.adult;
            const kidSub = kids * rates.child;
            const seniorSub = seniors * rates.senior;
            
            const entranceTotal = adultSub + kidSub + seniorSub;
            const facilityTotal = fPrice * nights;
            const grandTotal = entranceTotal + facilityTotal;

            // E. UPDATE CALCULATOR UI
            document.getElementById('brk_adult_qty').innerText = adults;
            document.getElementById('brk_adult_total').innerText = "₱" + adultSub.toLocaleString();
            
            document.getElementById('brk_kid_qty').innerText = kids;
            document.getElementById('brk_kid_total').innerText = "₱" + kidSub.toLocaleString();
            
            document.getElementById('brk_senior_qty').innerText = seniors;
            document.getElementById('brk_senior_total').innerText = "₱" + seniorSub.toLocaleString();

            document.getElementById('calc_entrance').innerText = "₱" + entranceTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
            document.getElementById('calc_facility').innerText = "₱" + facilityTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
            document.getElementById('calc_total').innerText = "₱" + grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
            
            // F. UPDATE HIDDEN INPUT PARA SA PHP
            document.getElementById('total_input').value = grandTotal.toFixed(2);

        } catch (e) {
            console.error("Calculation Error: ", e);
        }
    }

    // --- EVENT LISTENERS ---
    
    // 1. Para sa inputs na may calc-trigger class
    document.querySelectorAll('.calc-trigger').forEach(el => {
        el.addEventListener('input', calculateTotal);
        el.addEventListener('change', calculateTotal);
    });

    // 2. Global click listener para sa NiceSelect/Radio buttons
    document.getElementById('mainBookingForm').addEventListener('click', function() {
        setTimeout(calculateTotal, 50); 
    });

    // 3. Fallback interval para siguradong update lagi
    setInterval(calculateTotal, 1000);

    // Initial run
    calculateTotal();
});
</script>
  <!-- ================ middle section end ================= -->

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