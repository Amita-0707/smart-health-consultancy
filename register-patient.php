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
$var_email=$_POST['email'];
$var_password=$_POST['password'];
$var_dob=$_POST['dob'];
$var_gender=$_POST['gender'];
$var_phone=$_POST['phone'];
$var_address=$_POST['address'];
if($db->add_new_patient($var_name,$var_email,$var_password,$var_dob,$var_gender,$var_phone,$var_address))
{
	?>
	<script>
		alert("Congratulations!!!.. Your Registration Is Successful");
	</script>
	<?php
	echo"Record saved successfully";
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
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
$( document ).ready(function() {
    $('.txtOnly').bind('keyup blur',function(){ 
    var node = $(this);
    node.val(node.val().replace(/[^a-z]/g,'') ); }
);

$('#mobile-number-field').focusout(function(){
 var mobileNumber = $("#mobile-number-field").val();
    var mobileNumberPattern = /^[0-9]{10}$/;
    
    if (!mobileNumberPattern.test(mobileNumber)) {
      alert("Please enter a 10 digit mobile number.");
      return false;
    }
});
	
});
</script>
</head>

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

      <?php
require_once('header.php');
?>
      <br />


      <div class="margin1">
	  <br />
            <h1 style="text-align:center; color:#FFFFFF;">Patient Registration Form</h1>
			
			<hr />
			
            <form method="POST" action="register-patient.php" style="border:0px; color:#FFF;">
                  <label for="name">Name:</label>
                  <input type="text" id="name" class="txtOnly" style="color:#333" name="name" required placeholder="Enter Name"><br><br>

                  <label for="email">Email:</label>
                  <input type="email" id="email" name="email" required placeholder="Enter Email" style="background-color:#FFF; color:#333"><br><br>

                  <label for="password">Password:</label>
                  <input type="password" id="password" style="color:#333" name="password" required placeholder="Enter Password"><br><br>

                  <label for="dob">Date of Birth:</label>
                  <input type="date" style="color:#333" id="dob" name="dob" required  placeholder="Enter DOB"><br><br>

                  <label for="gender">Gender:</label>
                  <select id="gender" name="gender" required style="color:#333;">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                  </select><br><br>

                  <label for="phone">Phone Number:</label>
                  <input type="tel" id="phone" style="color:#333" name="phone" placeholder="Enter Phone Number" pattern="[0-9]{10}" required><br><br>

                  <label for="address">Address:</label>
                  <textarea id="address" style="color:#333" name="address" placeholder="Enter Address" required></textarea><br><br>
                  <center>
                        <input type="submit" name="submit_btn" value="Register">


            </form>


      </div>
      </div>
</body>
  

</html>
