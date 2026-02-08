<?php
	require_once('lib/class.php');
	$db = new project_class();
	
	$user_contact_no = $_SESSION['patient_login_id'];
	
	if(isset($_GET['delete_id']))
	{
		$delete_id = $_GET['delete_id'];
		
		$db->delete_user_info_diet($delete_id);
	}
?>
<html>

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

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">


<?php
require_once('header.php');
?>

<br />
<br />
<br /><br />
<br />
<div class="row">
    <h1 style="text-align:center; font-size:35px; color:#FFFFFF;">Excercise Plans</h1>
	<br />
<br />
<br />

      <div class="row">
            <div class="col">
                  

    <?php
	$registration_data = array();
	$registration_data = $db->get_all_data_patientside($user_contact_no);
	
	if(!empty($registration_data))
	{
		$counter = 0;
		foreach($registration_data as $row)
		{
			$id = $registration_data[$counter][0];
			$title = $registration_data[$counter][1];
			$discrip = $registration_data[$counter][2];
		
		?>
                              <div style="margin:auto; border:1px solid #333; margin-top:25px; width:80%; padding:8px; background-color:#EFEFEF;">
                                    <div style="color:#333; font-weight:bold; font-size:18px; text-align:center; text-transform:capitalize; margin-bottom:8px; border-bottom:1px dashed #333; padding-bottom:8px;"><?php echo $title?></div>
                                    <td><?php echo $discrip ?></td>
                              </div>
                              <?php
			$counter++;
		}
	}
	else
	{
		?>
		<div style="color:yellow; font-size:15px; text-align:center;">No Any Exercise Recommended From Doctors</div>
		<?php
	}
  ?>

                        <br />
						<br />

            </div>

      </div>




</body>

</html>
