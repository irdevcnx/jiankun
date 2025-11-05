<?php include 'header.php';
$currentYear=2021;
?>

<?php 
$news = array(
		
		"2021" => array(
				array("file"=>"doc/news/2021-08-29-NEW STRAITS TIMES-JIANKUN BAGS RECLAMATION, DEVELOPMENT DEAL.pdf", "title"=>"Jiankun bags reclamation, development deal", "date"=>"August 29, 2021 | New Straits Times" ),
				array("file"=>"https://focusmalaysia.my/jiankun-embarks-on-melaka-land-reclamation-for-hotel-resorts-venture/", "title"=>"Jiankun embarks on Melaka land reclamation for hotel & resorts venture", "date"=>"August 27, 2021 | Focus Malaysia" ),
				array("file"=>"https://www.msn.com/en-my/money/topstories/jiankun-international-inks-rda-with-malacca-state-govt-to-develop-hotels-resorts/ar-AANNymG", "title"=>"Jiankun International inks RDA with Malacca state govt to develop hotels, resorts", "date"=>"August 27, 2021 | NST Business" ),
 				array("file"=>"https://www.nst.com.my/business/2021/08/721840/jiankun-international-inks-rda-malacca-state-govt-develop-hotels-resorts", "title"=>"Jiankun International inks RDA with Malacca state govt to develop hotels, resorts", "date"=>"August 27, 2021 | New Straits Times" ),
				array("file"=>"https://www.orientaldaily.com.my/news/business/2021/08/26/433845", "title"=>"Embon全球企业与甲州政府 签署填海和开发协议", "date"=>"August 26, 2021 | Oriental Daily" ),
				array("file"=>"doc/news/2021-07-02-THE SUN DAILY-JIANKUN TO EXPAND LANDBANK IN ANTICIPATION OF DEMAND REBOUND.pdf", "title"=>"Jiankun to expand landbank in anticipation of demand rebound", "date"=>"July 2, 2021 | The Sun Daily" ),
				array("file"=>"doc/news/2021-07-01-NEW STRAITS TIMES-JIANKUN EXPECTS TO RIDE ON STRONGER DEMAND FOR PROPERTY.pdf", "title"=>"Jiankun expects to ride on stronger demand for property", "date"=>"July 1, 2021 | New Straits Times" ),
				array("file"=>"https://www.nst.com.my/business/2021/06/703725/worst-over-property-sector-jiankun-ceo", "title"=>"Worst is over for property sector: Jiankun CEO", "date"=>"June 30, 2021 | New Straits Times" ),
				array("file"=>"https://focusmalaysia.my/jiankun-to-benefit-significantly-as-property-demand-makes-a-comeback/", "title"=>"Jiankun to benefit significantly as property demand makes a comeback", "date"=>"June 30, 2021 | Focus Malaysia" ),
				array("file"=>"https://www.thesundaily.my/business/jiankun-to-expand-landbank-in-anticipation-of-property-demand-rebound-DY8023261", "title"=>"Jiankun to expand landbank in anticipation of property demand rebound", "date"=>"July 1, 2021 | The Sun Daily" ),
		),

		)
?>

<section class="single-page-header" style="background-image: url(img/banner/financial-report.png);">
	<div class="container">
		<div class="row">
			<div class="col-md-12 headtitle">
				<h2>Newsroom</h2>
			</div>
		</div>
	</div>
</section>
<style>
.tab-content, .smallPort{max-width:900px;margin:auto;padding:0;}
.manageBackground {
    padding: 40px 0 40px;
}
.newsrow{margin-bottom:30px;padding:20px;border:1px solid #444;}
.newsdiv2 p, .newsdiv2 a{margin-bottom:0;color:#444}
.newsdiv2 p span{color:#D1B458;}
@media (max-width: 992px) {
.newsdiv1{
	padding:20px;
	-ms-flex: 0 0 100%;
    flex: 0 0 100%;
    max-width: 100%;
}
.newsdiv{
	text-align:center;
	-ms-flex: 0 0 100%;
    flex: 0 0 100%;
    max-width: 100%
}
}	

.select-qr-box {
    width: 200px;
    padding-left:20px;
    background: #D1B458;
    font-weight: bold;
    color: white;
    outline: none;
}
.select-qr-box {
    -moz-appearance:none; /* Firefox */ 
     -webkit-appearance:none; /* Safari and Chrome */ 
    appearance:none; 
}


.select-qr-box option::after {
    content: "\ea99";
    font-family: IcoFont;
    padding-left: 5px;
}


select {
  -webkit-appearance: none;
  -moz-appearance: none;
  -ms-appearance: none;
  appearance: none;
  outline: 0;
  box-shadow: none;
  border: 0 !important;
  background: #2c3e50;
  background-image: none;
}
/* Remove IE arrow */
select::-ms-expand {
  display: none;
}
/* Custom Select */
.select {
  position: relative;
  display: flex;
  width: 10em;
  height: 3em;
  line-height: 3;
  background: white;
  overflow: hidden;
  border-radius: .25em;
/*   margin:auto; */
	
}
select {
  flex: 1;
  padding: 0 .5em;
  color: #fff;
  cursor: pointer;
/*   margin-left: auto; */
}
/* Arrow */
.select::after {
  content: '\25BC';
  position: absolute;
  top: 0;
  right: 0;
  padding: 0 1em;
  background: #D1B458;
  cursor: pointer;
  pointer-events: none;
  color: white;
  -webkit-transition: .25s all ease;
  -o-transition: .25s all ease;
  transition: .25s all ease;
}
/* Transition */
.select:hover::after {
  color: white;
}

@media (max-width: 1100px){
.smallPort {
    -ms-flex: 0 0 100%;
    flex: 0 0 100%;
    max-width: 100%;
}
.select {
	margin:auto;
}
}

</style>

<section class="manageBackground">
		<div class="container">
			
			<div class="row agmtable text-center">
				<div class="col-md-12 mb-4 smallPort text-center mb-4" >
		  				<div class="tab-navigation select select--multiple">
		  					<select class="select-qr-box" id="select-box">
								<?php foreach($news as $year => $data){?>
								<option value="<?=$year?>"><?=$year?></option>
								<?php }?>
							</select>
						</div>
					</div>
				<?php foreach($news as $year => $data){?>
				<div id="tab-<?=$year?>" class="tab-content row">
					<?php foreach($data as $key=> $val){?>
						<div class="col-md-12">
							<div class="row newsrow align-items-center">
								<div class="col-md-2 text-center newsdiv1">
									<img alt="" src="img/icon/File-icon.png">
								</div>
								<div class="col-md-10 newsdiv">
									<div class="newsdiv2 text-left">
										<p><span><?=$val["date"]?></span></p>
										<p><a href="<?=$val["file"]?>" target="_blank"><?=$val["title"]?></a></p>
									</div>
								</div>
							</div>
						</div>
					<?php }?>
				</div>
				<?php }?>
			</div>
		</div>
</section>


<?php include 'footer.php';?>



<script>
//hide all tabs first
$('.tab-content').hide();
$('.tab-title').hide();
//show the first tab content
$('#tab-<?=$currentYear?>').show();
$('#tab-title-<?=$currentYear?>').show();

$('#select-box').change(function () {
   dropdown = $('#select-box').val();
  //first hide all tabs again when a new option is selected
  $('.tab-content').hide();
  $('.tab-title').hide();
  //then show the tab content of whatever option value was selected
  $('#' + "tab-" + dropdown).show();    
  $('#' + "tab-title-" + dropdown).show();                                  
});



</script>