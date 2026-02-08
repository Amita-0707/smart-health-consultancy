<?php
require_once('lib/class.php');
$db = new project_class();

$title = "";

$flag = 0;
$discrip = "";
$succ_flag = 0;

if (isset($_POST['submit'])) {
$title = $_POST['title'];
$discrip = $_POST['discrip'];
$patient_id = $_POST['patient_id'];

if ($flag == 0) {

if($db->add_scrap_diet($title, $discrip,$patient_id))
{
$succ_flag = 1;
?>
<script>
alert("Diet added successfully");
</script>
<?php
}
$succ_flag = 1;
}

}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.min.css">

<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="Medically Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design">
<script type="application/x-javascript">
addEventListener("load", function() {
setTimeout(hideURLbar, 0);
}, false);

function hideURLbar() {
window.scrollTo(0, 1);
}
</script>
<!--//meta tags ends here-->
<!--booststrap-->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">

<!--//booststrap end-->

<!-- font-awesome icons -->
<link href="css/font-awesome.css" rel="stylesheet">
<!-- //font-awesome icons -->
<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen">
<!-- gallery-->
<link rel="stylesheet" href="css/slide2.webp" type="text/css" media="all">
<!-- clients-->

<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen">
<!-- banner text slider-->
<!--stylesheets-->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all">
<!-- banner text slider-->

<link href="file://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600" rel="stylesheet">
<!--//style sheet end here-->
<script type="text/javascript" src="file:///D:/xampp/htdocs/js/bootsrap.min.js"></script>
<script type="text/javascript" src="css/bootstrap.bundle.js.download"></script>

<title>Diet</title>
<!-- custom-theme -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="application/x-javascript">
addEventListener("load", function() {
setTimeout(hideURLbar, 0);
}, false);

function hideURLbar() {
window.scrollTo(0, 1);
}
</script>
<!-- //custom-theme -->
<!-- css files -->
<link rel="stylesheet" href="css2/jquery-ui.css" />
<link href="css2/style.css" type="text/css" rel="stylesheet" media="all">
<link href="//fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&amp;subset=devanagari,latin-ext"
rel="stylesheet">
<!-- //css files -->
<style>
.register-form {
width: 700px;
margin:auto;
}

</style>

<body>

<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">


<?php
require_once('header.php');
?>
<!-- section -->
<!-- section -->
<section class="register">
<?php
//require_once('header.php');
?>

<br />
<br />
<br />
<div class="register-full">
<div class="register-right">
<div class="register-in" style="height:700px;">
  <h1 style="text-align:center; color:#FFFFFF;">Diet</h1>
<br />
<hr />
<br />

  <!-- <div class="registerimg">
		<img src="images/doctor.png" alt="" />
  </div> -->
  <div class="register-form" style="align-items:center ;">
		<form action="diet.php" method="post">
			  <div class="fields-grid">
					
					
							<div class="">

								  <div class="input-group-icon input-group-icon-left  set-row">
										<span class="input-icon input-icon-left"><i
													class="fas fa-user"></i></span>
										<select class="form-control" name="patient_id">
										<option value="Select">Select Patient</option>
											 <?php
	$registration_data = array();
	$registration_data = $db->get_all_patient_registration_records();
	
	if(!empty($registration_data))
	{
		$counter = 0;
		foreach($registration_data as $row)
		{
			$id = $registration_data[$counter][0];
			$name = $registration_data[$counter][1];
			$email = $registration_data[$counter][2];
			$password = $registration_data[$counter][3];
			$dob = $registration_data[$counter][4];
			$gender = $registration_data[$counter][5];
			$phone = $registration_data[$counter][6];
			$address = $registration_data[$counter][7];
			$date = $registration_data[$counter][8];
			$time = $registration_data[$counter][9];
		?>
		<option value="<?php echo $phone; ?>"><?php echo $name; ?></option>
		<?php
			$counter++;
		}
	}
		?>
										</select>
										
								  </div>
							</div>
							
					<div class="col-sm-12 col-md-12 col-lg-12 form-group mb-12">
						 
						  <div class="input-group-icon input-group-icon-left  set-row">
								<span class="input-icon input-icon-left"><i
											class="fas fa-user"></i></span>
								<input type="text" name="title"
									  class="form-control form-control-air"
									  value="<?php echo $title; ?>" style="color:#FFF !important;"
									  placeholder="Enter title" required />
						  </div>
					</div>
					<div class="col-sm-12 col-md-12 col-lg-12 form-group mb-12">
						  
						  <div class="input-group-icon input-group-icon-left  set-row">
								<span class="input-icon input-icon-left"><i
											class="fas fa-user"></i></span>
								<textarea  id="area1" type="text" name="discrip"
									  value="<?php echo $discrip; ?>" style="color:#FFF !important; width:100%; height:200px;" 
									  placeholder="Enter discription" required /></textarea>
						  </div>
					</div>

					<center><input type="submit" onclick="nicEditors.findEditor('area1').saveContent();" name="submit" value="SUBMIT"></center>
					
			  </div>
			 
		</form>
  </div>
  <div class="clear"> </div>
</div>
</div>
<div class="clear"> </div>
</div>
<!-- copyright -->

</section>
<!-- //section -->


<script src="//js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
						
						
</script>
</body>
<!-- //body ends -->

</html>
