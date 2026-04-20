<?php
        $captcha;
        if(isset($_POST['g-recaptcha-response'])){
          $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
          echo "<script type='text/javascript'>alert('Please check the the captcha form.');window.history.go(-1);</script>";
          exit;
        }
        $secretKey = "6LfwAQgbAAAAAL30AFMXNGtLSdACtoxQq7DoBvj1";
        $ip = $_SERVER['REMOTE_ADDR'];
        // post request to server
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
        $response = file_get_contents($url);
        $responseKeys = json_decode($response,true);
        // should return JSON with success as true
        if($responseKeys["success"]) {
        	echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "contact-us.php"</script>';
        } else {
        	echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
        }
?>
<?
	$name = $_POST['name'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	$message = $_POST['message'];
	
	$headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Bcc: IRCNX <mizakamelia@gmail.com>\r\n";
	
		$subjectSend="Enquiry Form JIANKUN INTERNATIONAL BERHAD Website";
		
		
		
		
		$emailBody="Enquiry Form"."\n"."\n";
		$emailBody.="Name: ".$name."\n"."\n";
		$emailBody.="Email : ".$email."\n"."\n";
		$emailBody.="Phone : ".$phone."\n"."\n";
		$emailBody.="Message : ".$message."\n"."\n";
		
		
		$to = "general@jki.com.my";
		$sent = mail( $to, $subjectSend, $emailBody, $headers);


?>