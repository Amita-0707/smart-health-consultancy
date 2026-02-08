<?php
ini_set('display_errors', 0);
require_once('lib/class.php');
$db=new project_class();
$var_phone="";
$var_password="";
$password_error = "";
$phone_error  ="";
$success ="";
 
 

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
      
      <link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap.min.css" type="text/css">
      
      <!-- banner text slider-->
      <!--stylesheets-->
      <link href="css/style.css" rel="stylesheet" type="text/css" media="all">
      <!-- banner text slider-->

      <link href="file://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600" rel="stylesheet">
      <!--//style sheet end here-->
      <script type="text/javascript" src="js/bootsrap.min.js"></script>
      	<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>
	
	<script>
	    $(document).ready(function () {
    $('#example').DataTable();
});
	</script>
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

      <title> Meething List - Smart Health Consultancy</title>
</head>

<body>
<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

      <?php
require_once('header.php');
?>
      <br />


      <div class="margin1">
	  <br />
            <h1 style="text-align:center; color:#FFFFFF;"> Meeting List </h1>
			
			<hr />
		
           <div class="container">
               <table id="example" class="table table-striped table-bordered" style="width:100%; background: #fff;">
        <thead>
            <tr>
                <th>sl.</th>
                <th>user</th>
                <th>Subject</th>
                <th>Duration</th>
                <th>Meeting ID</th>
                <th>Password</th>
                <th>Start Date&Time</th>
                <th>Join</th>
            </tr>
        </thead>
        <tbody>
            <?
            $i=0;
            if(isset($_SESSION['patient_login_id']))
			{
             $sql=mysqli_query($con,"select * from meeting where patient_id='".$_SESSION['patient_login_id']."'");
			} elseif(isset($_SESSION['doctor_login_id'])) 	{
			 $sql=mysqli_query($con,"select * from meeting where doctor_id='".$_SESSION['doctor_login_id']."'");   
			}  else if(isset($_SESSION['admin_login_id'])) 	{
			 $sql=mysqli_query($con,"select * from meeting");   	    
			}
            if(mysqli_num_rows($sql) > 0) {
                while($row=mysqli_fetch_assoc($sql)){
                    
                $res = mysqli_fetch_assoc(mysqli_query($con,"select * from patient where phone='".$row['patient_id']."'"));    
            $i++;
            ?>
            <tr>
                <td><?=$i?></td>
                <th><?=$res['name']?></th>
                <td><?=$row['topic']?></td>
                <td><?=$row['duration']?></td>
                <td><?=$row['meeting_id']?></td>
                 <td><?=$row['password']?></td>
                <td><?=$row['start_date']?></td>
                <td><a href="<?=$row['join_url']?>" class="btn btn-success" target="_blank">Join</a></td>
            </tr>
            <? } } ?>
        </tbody>
         </table>
            
            
            
           </div> 


      </div>
      </div>
</body>

<script>
var today = new Date().toISOString().slice(0, 16);

document.getElementsByName("start_date")[0].min = today;
</script>
</html>
