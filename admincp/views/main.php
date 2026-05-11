<?php

if (!defined('_VALID_PHP'))
	die('Direct access to this location is not allowed.');
return;
?>


<div id="carouselExampleIndicators" class="carousel slide mb-3" data-ride="carousel">
	<ol class="carousel-indicators">
		<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
		<li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
		<li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
	</ol>
	<div class="carousel-inner">
		<div class="carousel-item active">
			<a href="https://www.adverteaser.com/">
				<img class="d-block w-100" src="<?= ADMINURL ?>images/main1.jpg" alt="First slide">
				<div class="carousel-caption d-none d-md-block">
					<h5>Lorem Ipsum</h5>
					<p>Lorem ipsun dolor sit amet</p>
				</div>
			</a>
		</div>
		<div class="carousel-item">
			<img class="d-block w-100" src="<?= ADMINURL ?>images/main2.jpg" alt="First slide">
			<div class="carousel-caption d-none d-md-block">
				<h5>Lorem Ipsum</h5>
				<p>Lorem ipsun dolor sit amet</p>
			</div>
		</div>
		<div class="carousel-item">
			<img class="d-block w-100" src="<?= ADMINURL ?>images/main3.jpg" alt="First slide">
			<div class="carousel-caption d-none d-md-block">
				<h5>Lorem Ipsum</h5>
				<p>Lorem ipsun dolor sit amet</p>
			</div>
		</div>
	</div>
	<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
		<span class="carousel-control-prev-icon" aria-hidden="true"></span>
		<span class="sr-only">Previous</span>
	</a>
	<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
		<span class="carousel-control-next-icon" aria-hidden="true"></span>
		<span class="sr-only">Next</span>
	</a>
</div>


<div class="position-relative overflow-hidden p-3 mt-6 p-md-5 m-md-1 text-center bg-light" style="background: url('<?= ADMINURL ?>images/login/imm2.jpg') no-repeat center top;">
	<div class="col-md-5 p-lg-5 mx-auto my-5">
		<h1 class="display-4 font-weight-normal">Punny headline</h1>
		<p class="lead font-weight-normal">And an even wittier subheading to boot. Jumpstart your marketing efforts with this example based on Apple's marketing pages.</p>
		<a class="btn btn-outline-secondary" href="#">Coming soon</a>
	</div>
</div>

<div class="row justify-content-center mt-3">

	<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-3">

		<div class="card">
			<img class="card-img-top" src="<?= ADMINURL ?>images/car1.jpg" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">Card title</h5>
				<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
				<a href="#" class="btn btn-primary">Go somewhere</a>
			</div>
		</div>

	</div>
	<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-3">

		<div class="card">
			<img class="card-img-top" src="<?= ADMINURL ?>images/car2.jpg" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">Card title</h5>
				<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
				<a href="#" class="btn btn-primary">Go somewhere</a>
			</div>
		</div>

	</div>
	<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-3">

		<div class="card">
			<img class="card-img-top" src="<?= ADMINURL ?>images/car3.jpg" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">Card title</h5>
				<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
				<a href="#" class="btn btn-primary">Go somewhere</a>
			</div>
		</div>

	</div>
	<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-3">

		<div class="card">
			<img class="card-img-top" src="<?= ADMINURL ?>images/car4.jpg" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">Card title</h5>
				<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
				<a href="#" class="btn btn-primary">Go somewhere</a>
			</div>
		</div>

	</div>

</div>



<script type="application/javascript">
	$('.carousel').carousel({
		interval: 2000
	})
</script>