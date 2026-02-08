
<?php 
require_once('lib/class.php');
$db=new project_class();

if(isset($_GET['logout']))
{
	unset($_SESSION['admin_login_id']);
}

if(isset($_POST['submit_btn']))
{
	$username=$_POST['username'];
	$var_password=$_POST['password'];

	$res_password = $db->get_password_from_admin($username);
	
  if($res_password!=""){
      if($var_password==$res_password){
		  
		  $_SESSION['admin_login_id']	=	$username;
		  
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
		alert("Incorrect username");
	</script>
	<?php			 
      $phone_error ="Incorrect username";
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
		addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); }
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
    <title>Admin Login</title>
    <style>
	
      body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
		border-radius:5px;
	
background-image:url('images/admin1.png');
background-size:100% 100%;
background-repeat:no-repeat;

		
		
		
      }
      h1 {
        text-align: center;
        color: #333;
		
		
	
      }
      form {
        width: 300px;
        margin: 0 auto;
        background-color:transparent;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
		
      }
      label {
        display: block;
        margin-bottom: 5px;
		border:2px;
		
      }
      input[type="text"],
      input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: none;
        border-radius: 5px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
      }
      input[type="submit"] {
        background-color: #333;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
      }
      input[type="submit"]:hover {
        background-color: #555;
      }
	  .topnav {

overflow: hidden;

background-color: #333;
margin-bottom: 110px;
display:inline-table; 

}

    </style>
  </head>
  <body>
   
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

  <?php
require_once('header.php');
?>  

<br />
<br />
<br /><br />
<br />
<br />
<br />
<br /> 
    <h1 style="text-align:center; color:#FFFFFF;">Admin Login</h1>
	<hr />
	<br />
    <form action="admin-login.php" method="POST" style="border:0px; color:#FFF;">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required placeholder="Enter username" style="color:#333">
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required  placeholder="Enter Password" style="color:#333">
	  <center>
      <input type="submit" name="submit_btn" value="Login">
    </form>
	</div>
	<script>
/* When the user clicks on the button, 
toggle between hiding and showing the dropdown content */
function myFunction() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown if the user clicks outside of it
window.onclick = function(e) {
  if (!e.target.matches('.dropbtn')) {
  var myDropdown = document.getElementById("myDropdown");
    if (myDropdown.classList.contains('show')) {
      myDropdown.classList.remove('show');
    }
  }
}
</script>
  </body>
</html>