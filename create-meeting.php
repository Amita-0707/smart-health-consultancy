<?php
require_once('lib/class.php');
$db=new project_class();
$var_phone="";
$var_password="";
$password_error = "";
$phone_error  ="";
$success ="";
 $patientid =  $_SESSION['patient_login_id'];

include_once 'Zoom_Api.php';

if(isset($_POST['submit_btn']))
{
extract($_POST);
$zoom_meeting = new Zoom_Api();

$data = array();
$data['topic'] 		= $_POST['topic'];
$data['start_date'] = date("Y-m-d h:i:s", strtotime($_POST['start_date']));
$data['duration'] 	= $_POST['duration'];
$data['type'] 		= 2;
$data['password'] 	= "";

try {
    
	$response = $zoom_meeting->createMeeting($data);
	
// 	echo "<pre>";
// 	print_r($response);
// 	echo "<pre>";
	
// 	echo "Meeting ID: ". $response->id;
// 	echo "<br>";
// 	echo "Topic: "	. $response->topic;
// 	echo "<br>";
// 	echo "Join URL: ". $response->join_url ."<a href='". $response->join_url ."'>Open URL</a>";
// 	echo "<br>";
// 	echo "Meeting Password: ". $response->password;
	
	$meeting_id = $response->id;
	$join_url = $response->join_url;
	$password = $response->password;
	
$inset = mysqli_query($con,"insert into meeting set doctor_id='$doctor_id',patient_id='$patientid',topic='$topic',start_date='".date("Y-m-d h:i:s", strtotime($_POST['start_date']))."',duration='$duration',
	                   type='2',password='$password',meeting_id='$meeting_id',join_url='$join_url'");
	
if($inset){
    $success='<div class="alert alert-success">Meeting Link has been generated<br>: <a href="'.$join_url.'" target="_blank"><b>Join Now</b></a></div>';
}	
	
    
	
} catch (Exception $ex) {
    echo $ex;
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
      <script type="text/javascript" src="js/bootsrap.min.js"></script>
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
      input[type="datetime-local"],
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

      <title>Create Meeting - Smart Health Consultancy</title>
</head>

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

      <?php
require_once('header.php');
?>
      <br />


      <div class="margin1">
	  <br />
            <h1 style="text-align:center; color:#FFFFFF;">Create Meeting</h1>
			
			<hr />
		
            <form method="POST" action="" style="border:0px; color:#FFF;">
                
                	<?=$success?>
                
                  <label for="name">Subject:</label>
                  <input type="text" id="name"  style="color:#333" name="topic" required placeholder="Enter Subject"><br><br>
                  
                  <label for="name">Doctor:</label>
                  <select style="color:#333" name="doctor_id" required>
                      <option value="">Select Doctor</option>
                      <?
                      $sql = "SELECT * FROM doctor ORDER BY name";
                      $result = $con->query($sql);
                      while ($row = $result->fetch_assoc()) {
                      ?>
                      <option value="<?=$row['phone']?>"><?=$row['name']?></option>
                      <? } ?>
                  </select>    
                      <br><br>

                  <label for="email">Start Date & Time:</label>
                  <input type="datetime-local" id="email" name="start_date" min="<?=date("Y-m-d")?>" required placeholder="Enter Email" style="background-color:#FFF; color:#333"><br><br>

                  

                  <label for="dob">Duration:</label>
                  <input type="tel" style="color:#333" id="dob" name="duration" min="5" required  placeholder="Enter Meeting Duration"><br><br>

                
                  <center>
                        <input type="submit" name="submit_btn" value="Create Meeting">


            </form>


      </div>
      </div>
</body>

<script>
var today = new Date().toISOString().slice(0, 16);

document.getElementsByName("start_date")[0].min = today;
</script>
</html>
