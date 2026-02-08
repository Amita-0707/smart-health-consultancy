<?php
require_once('lib/class.php');
$db=new project_class();
$var_phone="";
$var_password="";
$password_error = "";
$phone_error  ="";
$success ="";

if(isset($_GET['logout']))
{
	unset($_SESSION['patient_login_id']);
}

if(isset($_POST['submit_btn']))
{
	$var_phone=$_POST['phone'];
	$var_password=$_POST['password'];

	$res_password = $db->get_password_from_user($var_phone);
	
  if($res_password!=""){
      if($var_password==$res_password){
		  
		  $_SESSION['patient_login_id']	=	$var_phone;
		  
			header("Location:dashboard.php");
            $success = "login successfully";
      }
      else{
            $password_error= "Incorrect Password" ;
	?>
	<script>
		alert("Incorrect Password");
	</script>
	<?php			
			
      }
  }
  else{
	  
	 ?>
	<script>
		alert("Incorrect Phone No");
	</script>
	<?php			 
      $phone_error ="Incorrect phone no";
  }
}

?>
<html>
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

      <title>Patient Registration - Smart Health Consultancy</title>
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
            <h1 style="text-align:center; color:#FFFFFF;">Patient Login</h1>
			<hr />
            <form method="POST" action="patient-login.php"style="border:0px; color:#FFF;">


                  <label for="phone">Phone Number:</label>
                  <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="Enter Phone Number" style="color:#333" required>
                  <span style="color:red;"><?php echo $phone_error; ?></span><br>

                  <label for="password">Password:</label>
                  <input type="password" style="color:#333" id="password" name="password" required placeholder="Enter Password">
                  <span style="color:red;"><?php echo $password_error; ?></span>

                  <center>
                        <input type="submit" name="submit_btn" value="Login"><br>
                        <span style="color:red;"><?php echo $success ; ?></span><br>
                        

            </form>


      </div>
      </div>
</body>
  

</html>
