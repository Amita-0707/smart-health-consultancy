<?php
require_once('lib/class.php');
$db=new project_class();

$var_name="";
$var_email="";
$var_phone="";
$var_age="";
$var_sex="";
$var_specialization="";
$var_degree="";
$var_dob="";
$var_address="";
$var_password ="";
if(isset($_POST['submit']))
{
$var_name=$_POST['name'];
$var_email=$_POST['email'];
$var_phone=$_POST['phone'];
$var_age=$_POST['age'];
$var_sex=$_POST['sex'];
$var_specialization=$_POST['specialization'];
$var_degree=$_POST['degree'];
$var_dob=$_POST['dob'];
$var_address=$_POST['address'];
$var_password=$_POST['password'];
if($db->add_new_registration($var_name,$var_email,$var_phone,$var_age,$var_sex,$var_specialization,$var_degree,$var_dob,$var_address,$var_password))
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

      <title>Doctor's Account</title>
      <!-- custom-theme -->
     <meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Health Appointment Form Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- //custom-theme -->
<!-- css files -->
<link rel="stylesheet" href="css2/jquery-ui.css" />
<link href="css2/style.css" type="text/css" rel="stylesheet" media="all">
<link href="//fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&amp;subset=devanagari,latin-ext" rel="stylesheet">
      </script>
      <!-- //custom-theme -->
      <!-- css files -->
      <link rel="stylesheet" href="css2/jquery-ui.css" />
      <link href="css2/style.css" type="text/css" rel="stylesheet" media="all">
      <link href="//fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&amp;subset=devanagari,latin-ext"
            rel="stylesheet">
      <!-- //css files -->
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
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
			color:#FFF !important;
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
.color {
	color:white;
}
      </style>
</head>
<!-- body starts -->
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

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%; padding:0px !important; margin:0px !important;">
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
            <div class="register-full" style="margin-bottom:100px;">
                  <div class="register-right">
                        <div class="register-in">
                              <h1 style="text-align:center; font-size:35px; color:#FFFFFF;">Create Doctor's Account</h1>
							  <hr />
                              <div class="registerimg">
                                    <img src="images/doctor.png" alt="" />
                              </div>
                              <div class="register-form" style="margin-top:00px; color:#FFF; width:400px !important">
                                    <form action="#" method="post">
                                          <div class="fields-grid">
                                                <div class="styled-input">
                                                      <input type="text"   class="txtOnly" style="color:#FFF" name="name" required="">
                                                      <label>Full Name</label>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <input type="email" style="color:#FFF" name="email" required="">
                                                      <label>Email</label>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <input type="password" style="color:#FFF"  name="password" required="">
                                                      <label>Password</label>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <input type="tel" name="phone" style="color:#FFF" required="">
                                                      <label>Phone Number</label>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <input type="tel" name="age" style="color:#FFF" required="">
                                                      <label>Age</label>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <h2>Sex :</h2>
                                                      <input type="radio" name="sex" value="male" checked> Male
                                                      <input type="radio" name="sex" value="female"> Female
                                                </div>
                                                <div class="styled-input" >
                                                      <select id="category1" style="color:black" name="specialization" required="">
                                                            <option value="Specialization">Specialization*</option>
                                                            <option value="Cardiology">Cardiology</option>
                                                            <option value="Heart Surgery">Heart Surgery</option>
                                                            <option value="Skin Care">Skin Care</option>
                                                            <option value="Body Check-up">Body Check-up</option>
                                                            <option value="Numerology">Numerology</option>
                                                            <option value="Diagnosis">Diagnosis</option>
                                                            <option value="Others">Others</option>
                                                      </select>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input" >
                                                      <select id="category2" style="color:black" name="degree" required="">
                                                            <option value="" >Choose Degree*</option>
                                                            <option value="MBBS">MBBS</option>
                                                            <option value="MS">MS</option>
                                                            <option value="MD">MD</option>
                                                            <option value="BAMS">BAMS</option>
                                                            <option value="BHMS">BHMS</option>
                                                            <option value="BPT">BPT</option>
                                                            <option value="BDS">BDS</option>
                                                            <option value="BSMS">BSMS</option>
                                                            <option value="BNYS">BNYS</option>
                                                      </select>
                                                      <span></span>
                                                </div>
                                                <div class="styled-input">
                                                      <input class="date" style="color:#FFF" id="datepicker" name="dob" type="text"
                                                            value="MM/DD/YYYY" onfocus="this.value = '';"
                                                            onblur="if (this.value == '') {this.value = 'MM/DD/YYYY';}"
                                                            required="">
                                                </div>

                                                <div class="clear"></div>
                                          </div>
                                          <div class="styled-input">
                                                <label class="list">Please enter your hospital
                                                      address<span></span></label>
                                                <textarea name="address" style="color:#FFF"></textarea>
                                                <span></span>
                                          </div>
                                          <input type="submit" name="submit" value="SUBMIT">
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
      <!-- //Calendar --> </div>      

</body>
<!-- //body ends -->

</html>
