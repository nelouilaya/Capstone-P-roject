<?php

	require_once "landing-page/includes/page-titles.php";
	require_once "config/conn.php";

	$productPictureFolderPath = "uploads/product-images/";
    $categoryPictureFolderPath = "uploads/category-images/";

	$pageName = isset($_GET["page"]) ? $_GET["page"] : "main";
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<title>
		Groove Monkey Bistro: <?php echo htmlspecialchars($pageTitles[$pageName]); ?>
	</title>	

	<link rel="shortcut icon" type="image-x-icon" href="assets/global/images/gmb-logo.png">

    <!-- CSS/CDN Files -->
    <link href="assets/users/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/users/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/users/css/global.css" rel="stylesheet">
    <link href="assets/users/css/index.css" rel="stylesheet">
    <script src="assets/users/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap 5 Icons CDN/Google Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Monoton&display=swap" rel="stylesheet">
    <!-- CSS/CDN Files -->
	

</head>

<body>

	<?php
		include_once "landing-page/includes/header.php";
	?>

	<?php
		$pagePath = "landing-page/pages/$pageName.php";

        if(file_exists($pagePath)) {
            include_once $pagePath;
        }

        else {
            $pageName = "main";
            include_once "landing-page/pages/main.php";
        }
	?>

	<section id="footer" class="p_3 bg-dark">

		<div class="container-xl">

			<div class="footer_1 row">

				<div class="col-md-3">

					<div class="footer_1i">

						<h4 class="mb-4">
							<a class="text-white" href="index.html">
								<img src="assets/global/images/gmb-logo-small.png" alt="company Logo" width="110" height="80">
							</a>
						</h4>

						<h6 class="text-white-50">
							<i class="fa fa-phone-square col_yell me-1"></i> 
							+63 917 123 4567
						</h6>

						<h6 class="text-white-50 mt-3">
							<i class="bi bi-geo-alt-fill col_yell me-1"></i> 
							Poblaction West (Back of Marayo Bank), Oton, Iloilo 5020
						</h6>
						
						
					</div>

				</div>

				<div class="col-md-3">

					<div class="footer_1i">

						<h5 class="text-white mb-4"> Store Hours </h5>

						<h6 class="text-white-50 lh-base"> Monday - Sunday <br>
							<span class="col_yell">9:00 AM</span> - <span class="col_yell">11:00 PM</span>
						</h6>

					</div>

				</div>

				<div class="col-md-3">
					<div class="footer_1i">
						<h5 class="text-white mb-4"> Menu Categories </h5>

						<div class="row footer_1ism">

							<h6 class="fw-normal col-md-12 col-6">
								<a class="text-white-50" href="#"> Main Dish </a>
							</h6>

							<h6 class="fw-normal col-md-12 col-6">
								<a class="text-white-50" href="#"> BBQ & Grill </a>
							</h6>

							<h6 class="fw-normal col-md-12 col-6">
								<a class="text-white-50" href="#"> Snacks and Ramen </a>
							</h6>

							<h6 class="fw-normal col-md-12 col-6">
								<a class="text-white-50" href="#"> Coffee & Beverages </a>
							</h6>

						</div>

					</div>

				</div>

			</div>

			<hr class="hr_bg mt-4 mb-4">

			<div class="footer_2 row">

				<div class="col-md-8">

					<div class="footer_2l">
						<p class="mb-0 text-white-50">
							© <span class="col_yell" id="currentYear"></span> | 
							<span class="col_blue">Gr</span><span class="col_yell">oo</span><span class="col_blue">ve</span>
							<span class="col_blue">Monkey</span>
							. All Rights Reserved 
						</p>
					</div>
				</div>
								
			</div>
		</div>
	</section>

	<!-- Script Files -->
	<script src="assets/global/js/show-passwords.js"></script>
    <script src="assets/global/js/toggle-forms.js"></script>
	<!-- Script Files -->

	<!-- SweetAlert CDN -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<!-- SweetAlert CDN -->

	<script>
		window.onscroll = function () { 
			myFunction() 
		};

		var navbar_sticky = document.getElementById("navbar_sticky");
		var sticky = navbar_sticky.offsetTop;
		var navbar_height = document.querySelector('.navbar').offsetHeight;

		function myFunction() {
			if (window.pageYOffset >= sticky + navbar_height) {
				navbar_sticky.classList.add("sticky")
				document.body.style.paddingTop = navbar_height + 'px';
			} else {
				navbar_sticky.classList.remove("sticky");
				document.body.style.paddingTop = '0'
			}
		}

		document.getElementById("currentYear").textContent = new Date().getFullYear();
	</script>

	<!-- SweetAlert -->
	<?php if (isset($_SESSION["alert-status"]) && $_SESSION["alert-status"] !== ""): ?>
        <script>
            const notification = <?php echo $_SESSION["alert-status"]; ?>;
            Swal.fire({
                icon: notification.icon || 'info',
                title: notification.title || '',
                text: notification.message || '',
                showConfirmButton: false,
                timer: 3000
            });
        </script>

        <?php unset($_SESSION["alert-status"]); ?>
    <?php endif; ?>
	<!-- SweetAlert -->

	<!-- Tool Tips -->
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
			var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl);
			});
		});
	</script>

</body>

</html>