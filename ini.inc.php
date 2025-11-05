<?php
	if(preg_match("/^.*irchartnexus\.com.*$/",$_SERVER["HTTP_HOST"]))
{	
	$host = explode(".", $_SERVER["HTTP_HOST"]);
	if(count($host) == 3)
	{
		//for DEV & UAT
		include($_SERVER["DOCUMENT_ROOT"]."/../html/s/ircnx.php");
	}
	else
	{
		include($_SERVER["DOCUMENT_ROOT"]."/../../irchart/public_html/s/ircnx.php");
	}
	
	
}
else 
{
	$co_link = "http://www.jki.com.my";
	$ir_link = "http://ir2.chartnexus.com";
}

$co_link .= "/";
$ir_link .= "/jiankun/";

if($_SERVER["HTTP_HOST"] == "localhost")
{
	$co_link = "/IRv3/IR_Client_Site_Jiankun_2/";
	$ir_link = "/IRv3/ir.chartnexus.com_jiankun/";
}



	$companyID=149;
	$companyname="JIANKUN INTERNATIONAL BERHAD";
	$companyImage="8923";
	$countryListed="klse";
	$marketID="2";
	


?>

