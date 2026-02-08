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

	if($db->add_scrap($title, $discrip,$patient_id))
	{
	$succ_flag = 1;
	?>
	<script>
	alert("Excercise added successfully");
	</script>
	<?php
	}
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

<title>Exercise</title>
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

</head>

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
<section class="register">
<br />
<br />
<br />
<br />

<br />
<br />
<div class="register-full">
<div class="register-right">
	<div class="register-in" style="height:700px;">
		  <h1 style="text-align:center; color:#FFFFFF;">Exercise</h1>
		  <br />
<hr />
<br />
		  <div class="register-form" style="align-items:center ;">
				<form action="#" method="post">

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
							
							
							<div class="">

								  <div class="input-group-icon input-group-icon-left  set-row">
										<span class="input-icon input-icon-left"><i
													class="fas fa-user"></i></span>
										<input type="text" name="title"
											  class="form-control form-control-air"
											  value="<?php echo $title; ?>"
											  placeholder="Enter title" style="color:#FFF !important;" required />
								  </div>
							</div>
							<div class="col-sm-12 col-md-12 col-lg-12 form-group mb-12">
								 
								  <div class="input-group-icon input-group-icon-left  set-row">
										<span class="input-icon input-icon-left"><i
													class="fas fa-user"></i></span>
										<textarea  id="area1"  rows="7" cols="50" style="color:#FFF" type="text" name="discrip" class="form-control form-control-air"
											  
											  placeholder="Enter discription" required /><?php echo $discrip; ?></textarea>
								  </div>
							</div>

							<center><input style="align-items:center ;" onclick="nicEditors.findEditor('area1').saveContent();" style="color:#FFF !important; background-color:orange !important;" type="submit" name="submit"
								  value="SUBMIT"></center>
							<div class="clear"> </div>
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

<!-- Default-JavaScript -->
<script type="text/javascript" src="js2/jquery-2.1.4.min.js"></script>

<!-- Calendar -->
<script src="js2/jquery-ui.js"></script>
<script>
$(function() {
$("#datepicker,#datepicker1").datepicker();
});
</script>
<!-- //Calendar -->


<script src="//js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
						
						
</body>
</html>