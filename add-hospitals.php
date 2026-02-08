 <?php
require_once('lib/class.php');
$db=new project_class();



$var_name="";
$var_email="";
$var_password="";
$var_dob="";
$var_gender="";
$var_phone="";
$var_address="";
if(isset($_POST['submit_btn']))
{
	$var_name=$_POST['name'];
	$specialization=$_POST['specialization'];
	$var_phone=$_POST['phone'];
	$var_email=$_POST['email'];
	$hospital_time=$_POST['hospital_time'];
	$var_address=$_POST['address'];
	$map_location=$_POST['map_location'];

if($db->add_new_hospital($var_name,$specialization,$var_phone,$var_email,$hospital_time,$var_address,$map_location))
{
	?>
	<script>
		alert("Hospital Added Successfully");
	</script>
	<?php
	echo"Hospital saved successfully";
}
}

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
		
      <div class="margin1">
            <h1 style="text-align:center; color:#FFFFFF;">Add Hospital </h1>
			<hr />
            <form method="POST" action=""style="border:0px; color:#FFF;">
	
		<div style="text-align:center;">
			<br />
			

		      <form method="POST" action="register-patient.php" style="border:0px; color:#FFF; text-align:left !important;">
                  <label for="name"> Hospital Name:</label>
                  <input type="text" id="name"  style="color:#333" name="name" required placeholder="Enter Name"><br><br>

                  <label for="password">Specialization:</label>
                  <input type="text" id="password" style="color:#333" name="specialization" required placeholder="Enter Specialization"><br><br>
					
				<label for="phone">Phone Number:</label>
                  <input type="tel" id="phone" style="color:#333" name="phone" placeholder="Enter Phone Number" pattern="[0-9]{10}" required><br><br>
				  
					<label for="email">Email:</label>
                  <input type="email" id="email" name="email" required placeholder="Enter Email" style="background-color:#FFF; color:#333"><br><br>

					<label for="">Hospital Time :</label>
                  <input type="text" name="hospital_time" required placeholder="Enter Hospital Time" style="background-color:#FFF; color:#333"><br><br>
				  
                  <label for="address">Address:</label>
                  <textarea id="address" style="color:#333" name="address" placeholder="Enter Address" required></textarea><br><br>
                  <center>
				  
                  <label for="dob">Map Location:</label>
                  <input type="text" style="color:#333" id="dob" name="map_location" required  placeholder="Enter Location"><br><br>

             
                  <input type="submit" name="submit_btn" value="Add Hospital">
            </form>
      </div>
      
		</div>	
            </form>
      </div>
	  	
		
</body>
</html>