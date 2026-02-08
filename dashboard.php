 <?php
require_once('lib/class.php');
$db=new project_class();

?>
<html>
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
      <style>
      body {
            font-family: Arial, sans-serif;
            background-image: url('images/pat-reg.jpg');
            background-size: 100% 100%;

            background-repeat: no-repeat;
      }

      h1 {
            text-align: center;
      }

      form {
            margin: 0 auto;
            width: 50%;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
      }

      label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
      }

      input[type="text"],
      input[type="email"],
      input[type="password"],
      input[type="date"],
      input[type="tel"],
      textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            margin-bottom: 10px;
      }

      select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            margin-bottom: 10px;
      }

      input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
      }

      input[type="submit"]:hover {
            background-color: #3e8e41;
      }

      .topnav {

            overflow: hidden;

            background-color: #333;
            margin-bottom: 110px;
            display: inline-table;

      }

      .topnav a {

            float: left;

            color: #f2f2f2;

            text-align: center;

            padding: 14px 16px;

            text-decoration: none;

            font-size: 17px;

      }

      .topnav a:hover {

            background-color: #ddd;

            color: black;

      }

      .topnav a.active {

            background-color: #4CAF50;

            color: white;

      }

      .margin1 {
            margin-top: 150px;
      }

      </style>

      <title>Dashabord</title>
</head>

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

      <?php
require_once('header.php');
?>
      <br />
<br />
<br />

		<?php
			if(isset($_SESSION['patient_login_id']))
			{
		?>

      <div class="margin1">
            <h1 style="text-align:center; color:#FFFFFF;">Dashboard - Patient </h1>
			<hr />
            <form method="POST" action=""style="border:0px; color:#FFF;">
	
			<div style="font-size:22px; text-align:center; border:1px dashed #DFDFDF; padding:15px;">
			
				Login User - 
				<?php echo $db->get_patient_name_from_mob_no($_SESSION['patient_login_id']); ?>
				( <?php echo $_SESSION['patient_login_id']; ?> ) <br />
				<a href="patient-login.php?logout" style="color:yellow; margin-left:25px; font-size:17px; font-weight:bold;">Logout</a>
			</div>

		<div style="text-align:center;">
			<br />
			<a href="view-diet.php" class="btn btn-success" style="font-weight:bold; margin:l0px;">View Diet Plans</a>
			<a href="view-excercises.php" class="btn btn-success" style="font-weight:bold; margin:l0px;">View Excercises</a>
			<a href="video-consultant.php" class="btn btn-warning" style="font-weight:bold; margin:l0px;">Video Consult</a>
			<a href="create-meeting.php" class="btn btn-success" style="font-weight:bold; margin:l0px;">Create Meeting</a>
		</div>	
            </form>
      </div>
	  
	  <?php
			}
			else if(isset($_SESSION['doctor_login_id']))
			{
		?>

      <div class="margin1">
            <h1 style="text-align:center; color:#FFFFFF;">Dashboard - Doctor </h1>
			<hr />
            <form method="POST" action=""style="border:0px; color:#FFF;">
	
			<div style="font-size:22px; text-align:center; border:1px dashed #DFDFDF; padding:15px;">
			
				Login User - 
				<?php echo $db->get_doctor_name_from_mob_no($_SESSION['doctor_login_id']); ?>
				( <?php echo $_SESSION['doctor_login_id']; ?> ) <br />
				<a href="doctor-login.php?logout" style="color:yellow; margin-left:25px; font-size:17px; font-weight:bold;">Logout</a>
			</div>

		<div style="text-align:center;">
			<br />
			
			<a href="video-consultant.php" class="btn btn-warning" style="font-weight:bold; margin:l0px;">Video Consult</a>
			<br />
			<br />
			
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="exercise.php">Add Exercise</a>
			
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="exercise-report.php">Exercise Report</a>
			
			<br /><br />
			
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="diet.php">Add Diet Plans</a>
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="diet-report.php">Diet Report</a>
			
			<br /><br />
						
			<a href="view-diet.php" class="btn btn-success" style="font-weight:bold; margin:l0px;">View Diet Plans</a>
			<a href="view-excercises.php" class="btn btn-success" style="font-weight:bold; margin:l0px;">View Excercises</a>
			
		</div>	
            </form>
      </div>
	  
	  <?php
			}
			else if(isset($_SESSION['admin_login_id']))
				{
		?>
		
		
      <div class="margin1">
            <h1 style="text-align:center; color:#FFFFFF;">Dashboard - Admin </h1>
			<hr />
            <form method="POST" action=""style="border:0px; color:#FFF;">
	
			<div style="font-size:22px; text-align:center; border:1px dashed #DFDFDF; padding:15px;">
			
				Login User - 
				
				 <?php echo $_SESSION['admin_login_id']; ?>  <br />
				<a href="admin-login.php?logout" style="color:yellow; margin-left:25px; font-size:17px; font-weight:bold;">Logout</a>
			</div>

		<div style="text-align:center;">
			<br />
			
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="report_doc.php">Doc Report</a>
			<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="report_user.php">User Report</a>
			
				<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="add-hospitals.php">Add Hospital</a>
				
					<a  class="btn btn-success" style="font-weight:bold; margin:l0px;" href="hospital-report.php">Hospital Report</a>
		</div>	
            </form>
      </div>
	  	
		
<?php		
				}
	  ?>



</body>
</html>