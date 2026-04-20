<?php include 'header.php';?>
<style>

.submitButton{
	border: none;
    padding: 15px 0;
    width: 100%;
    margin: 0;
    background: #D1B458;
    color: #fff;
    border-radius: 0;
    max-width: 150px;
    border-radius: 0;
    margin-top: 30px;
}
</style>
<section class="single-page-header" style="background-image: url(img/banner/contactUs.png);">
	<div class="container">
		<div class="row">
			<div class="col-md-12 headtitle">
				<h2>Contact Us</h2>
			</div>
		</div>
	</div>
	
	<div class="container mt-12">
		<div class="row">
			<div class="col-md-6" style="background: white;padding:0">
				<div class="contact-form text-left formContact">
						<p>Feel free to contact us.<br/>
						We will get back to you as soon as possible.</p>
					<form name="myform"  id="contact-form"  action="contactusEnquiries.php" method="post">
						<div class="form-group">
							<input type="text" placeholder="Name" class="form-control" name="name" id="name">
						</div>
						
						<div class="form-group">
							<input type="email" placeholder="Email" class="form-control" name="email" id="email">
						</div>
						
						<div class="form-group">
							<input type="text" placeholder="Phone" class="form-control" name="phone" id="phone">
						</div>
						
						<div class="form-group">
							<input type="text" placeholder="Message" class="form-control" name="message" id="message">
						</div>
						<div class="form-group">
							<div class="g-recaptcha" data-sitekey="6LfwAQgbAAAAAHMwyhnH4iZDzM2HWlhfaXpzRyn0"></div>
						</div>
						<div id="cf-submit" class="text-center">
							<button type="submit" class="btn btn-transparent submitButton" >Submit</button>
						</div>						
						
					</form>
				</div>
			</div>
			<div class="col-md-6" style="background: rgba(000, 0, 0, 0.4);padding:0">
				<div class="contactuspage">
					<p>JIANKUN INTERNATIONAL BERHAD<br/>
					L21-03, Level 21, PJX-HM Shah Tower,<br/>
					No. 16A, Persiaran Barat,<br/>
					46050 Petaling Jaya, Selangor Darul Ehsan.</p>
					
					<p>Phone: +603-7932 3666<br/>
					 Fax: +603-7932 2866</p>
					
					<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15935.841608709618!2d101.6367869!3d3.1051735!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc4bdb75e64f9b%3A0x5cb671a569f81d8a!2sPJX%20HM%20Shah%20Tower!5e0!3m2!1sen!2smy!4v1639558274454!5m2!1sen!2smy" width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
				</div>
			
			</div>
		</div>
	</div>
</section>




<?php include 'footer.php';?>

<script src='https://www.google.com/recaptcha/api.js' async defer></script>