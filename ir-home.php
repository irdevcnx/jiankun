<?php include 'header.php';?>

<section class="single-page-header" style="background-image: url(img/banner/investorHome.png);">
	<div class="container">
		<div class="row">
			<div class="col-md-12 headtitleHome text-left">
				<h2>Investor Relations</h2>
			</div>
			
			<div class="col-md-6 text-left theinvestorpad">
				<?php include 'stock.php';?>
			</div>
			
			<div class="col-md-6 text-left theinvestorpad">
				<div class="grph">
				<?php 
		      			$mode="dark";
		      			$counter_key="2_8923";
		      			$chart_width = 200;
		      			$chart_height = 120;
		      			$span_font_size=20;
		      			$font_size=12;
		      			$font_color = "#fff";
						include ('../s/irchartv2/jiankun/linechart.php');
					?>
				</div>
				<div class="viewMore text-right">
					<a href="stock-info.php"><img alt="" src="img/icon/view-more white.png"></a>
				</div>
			</div>
		</div>
	</div>
</section>


<section class="PageBackground">
		<div class="container">
			<div class="row text-justify">
				<div class="col-md-6 PdfarQr PdfarQrCol">
					<div class="row rowPDF">
						<div class="col-md-4 text-center">
							<div class="arIcon">
								<img alt="" src="img/icon/Annual-report.png">
							</div>
							<div class="viewMore">
								<a href="annual-report.php"><img alt="" src="img/icon/view-more-orange.png"></a>
							</div>
						</div>
						<div class="col-md-8">
							<div class="row">
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/ar/2019.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> 2019</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/ar/2018.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> 2018</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/ar/2017.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> 2017</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/ar/2016.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> 2016</a>
								</div>
							</div>
						</div>
					</div>				
				</div>
				<div class="col-md-6 PdfarQrCol">
					<div class="row rowPDF">
						<div class="col-md-4 text-center">
							<div class="arIcon">
								<img alt="" src="img/icon/Quarterly-report.png">
							</div>
							<div class="viewMore">
								<a href="quarterly-report.php"><img alt="" src="img/icon/view-more-orange.png"></a>
							</div>
						</div>
						<div class="col-md-8">
							<div class="row">
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/qr/2020 Q4.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> Q42020</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/qr/2020 Q3.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> Q32020</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/qr/2020 Q2.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> Q22020</a>
								</div>
								<div class="col-md-6 col-sm-6 text-center arIconPDF">
									<a href="doc/qr/2020 Q1.pdf" target="_blank"><img alt="" src="img/icon/pdf.png" class="pdfIcon"> Q12020</a>
								</div>
							</div>
						</div>
					</div>				
				</div>
			</div>
		</div>
</section>

<section id="otherinfo" class="section-sm">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-12 investorIR text-left mb-4">
						<h2>Other Investor Information</h2>
					</div>
					<div class="col-md-4 financialPath">
						<a href="financial-calendar.php">
							<img alt="" src="img/icon/Financial-calender.png" class="otherIcon">
							<h2>Financial Calendar</h2>
						</a>
					</div>
					<div class="col-md-4 financialPath">
						<a href="<?=$co_link?>corporate-governance.php">
							<img alt="" src="img/icon/Corporate-Governance.png" class="otherIcon">
							<h2>Corporate Governance</h2>
						</a>
					</div>
					<div class="col-md-4 financialPath">
						<a href="agm.php">
							<img alt="" src="img/icon/AGM-report.png" class="otherIcon">
							<h2>AGM  Reports</h2>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="about-shot-info bgground section-small">
	<div class="container">
		<div class="row">
			<div class="col-md-12 mt-20">
			
				<div class="headerTitleblack text-left">
					<h1>Announcements</h1>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="about-shot-info section-small">
	<div class="container">
		<div class="row">
			<?php 
				require_once('../s/dbconf.php');
				require_once('../s/dbconn.php');
				$news = "SELECT id, url, date, title, ann_type, DATE_FORMAT(date, '%Y') AS 'Year', DATE_FORMAT(date, '%m') AS 'Month Num', DATE_FORMAT(date, '%b') AS 'Month Short',  DATE_FORMAT(date, '%d') AS 'Day',ann_type, DATE_FORMAT(date, '%Y%m%d') AS 'yymmdd' FROM `ann_url` WHERE stockcode = '".$companyImage."' order by id desc LIMIT 3";
				$result = SQL_Query($news) or die(mysql_error());
				while($rs = mysql_fetch_array($result)){
				$title = $rs["title"];
				$title_num = strlen($title);
				if($title_num>60){
				$title = substr($title , 0, 60);
				$title = $title.' ...';
				}
			?>
			<div class="col-md-4 annCol">
				<a target='_self' style='color: #666666; text-decoration: none;' href='onenew.php?id=<?php echo $rs["id"];?>&type=Announcement' rel='gb_pageset[search_sites]'>
				<div class="announcementSection text-center">
					<p><?php echo $title; ?></p>
					<h3><?php echo $rs['Month Short']; ?> <?php echo $rs['Day']; ?> <?php echo $rs["Year"]; ?></h3>
				</div>
				</a>
			</div>
			<?php $i++;};?>
			<div class="col-md-12">
				<div class="viewMore">
					<a href="announcement.php"><img alt="" src="img/icon/view-more-orange.png"></a>
				</div>
			</div>
				
		</div>
	</div>
</section>
<section id="contactSection">
	<div class="container">
		<div class="row">
			<div class="col-md-6 career">
				<div class="headerTitlewhite text-left">
					<h2>IR Contact</h2>
				</div>
				<table class="contactTable text-left">
						<tbody>
							<tr>
								 <td class="fontBlue"><img alt="" src="img/icon/ir-Location.png"></td>
								 <td><p>JIANKUN INTERNATIONAL BERHAD<br/>
										Unit 106, Block G,<br/>
										Pusat Dagangan Phileo Damansara 1,<br/>
										No.9, Jalan 16/11 (Off Jalan Damansara),<br/>
										46350, Petaling Jaya, Selangor Darul Ehsan,
										Malaysia.</p></td>
						    </tr>
							<tr>
								 <td class="fontBlue"><img alt="" src="img/icon/ir-Phone.png"></td>
								 <td><p>+603-7932 3666</p></td>
							</tr>
							<tr>
							<td class="fontBlue"><img alt="" src="img/icon/ir-Fax.png"></td>
								<td><p>+603-7932 2866</p></td>
						    </tr>
						 </tbody>
				</table>
			</div>
			<div class="col-md-6">
				<div class="contactUs">
					<div class="headerTitlewhite text-left">
						<h2>Email Alerts</h2>
						<div class="form-row">
							<div class="form-group col-md-12">
					              	<input type="text" id="nameA" class="form-control" placeholder="Your Name" name="name" value="Name" onmouseover="inputOver(this,'Name');" onmouseout="inputOut(this,'Name');">
					        </div>
					        <div class="form-group col-md-12">
									<select class="form-control" name="iid">
									 <option value="0">
											Select One
										</option>
											  <option value="1">
											Institutional Investor  
										</option>
											  <option value="2">
											Retail Investor  
										</option>
											  <option value="3">
											Industry Observer  
										</option>			      
								</select>
							</div>
					        <div class="form-group col-md-12">
					              	<input class="form-control" type="text" name="email1" value="Email address" placeholder="Your Email" onmouseover="inputOver(this,'Email address');" onmouseout="inputOut(this,'Email address');">
					        </div>
					        <div class="col-md-12 emailalertsubmit">
								<div class="text-center">Submit</div>
							</div>
					     </div>
					           
					   
					  </form>
					</div>
					
				
				</div>
			</div>
		</div>
		
	</div>
</section>


<?php include 'footer.php';?>