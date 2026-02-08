<?php
	require_once('lib/class.php');
	$db = new project_class();
	
	if(isset($_GET['delete_id']))
	{
		$var_delete_id = $_GET['delete_id'];
		
		$db->delete_record_from_doctor($var_delete_id);
	}
?>
<html>
<head>
	<title>Doctor Report</title>
	
	
	<!--Import/Include CSS files-->
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
	<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.css" />
	<link rel="stylesheet" type="text/css" href="css/bootstrap-utilities.css" />
	
	<!--Import/Include JS/Jquery Files-->
	<script type="text/javascript" src="js/bootstrap.js"></script>
	<script type="text/javascript" src="js/bootstrap.bundle.js"></script>
	<link rel="stylesheet" type="text/css" href="./final_files/bootstrap.css">
<link rel="stylesheet" type="text/css" href="./final_files/bootstrap-grid.min.css">

	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<script type="application/x-javascript">
		addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); }
	</script>
	<!--//meta tags ends here-->
	<!--booststrap-->
	<link href="./final_files/bootstrap.css" rel="stylesheet" type="text/css" media="all">

	<!--//booststrap end-->

	<!-- font-awesome icons -->
	<link href="./final_files/font-awesome.css" rel="stylesheet">
	<!-- //font-awesome icons -->
	<link rel="stylesheet" href="./final_files/chocolat.css" type="text/css" media="screen">
	<!-- gallery-->
	<link rel="stylesheet" href="./final_files/slide2.webp" type="text/css" media="all">
	<!-- clients-->

	<link rel="stylesheet" href="./final_files/flexslider.css" type="text/css" media="screen">
	<!-- banner text slider-->
	<!--stylesheets-->
	<link href="./final_files/style.css" rel="stylesheet" type="text/css" media="all">
	<!-- banner text slider-->

	<link href="file://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600" rel="stylesheet">
	<!--//style sheet end here-->
<script type="text/javascript" src="file:///D:/xampp/htdocs/js/bootsrap.min.js"></script>
<script type="text/javascript" src="./final_files/bootstrap.bundle.js.download"></script>
</head>
<body>

<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">

<?php
require_once('header.php');
?>

<br />
<div class="row">
    
    <h1 style="text-align:center; color:#FFFFFF;">Doctors Report</h1>
	<br />
<hr />
<br />
    <div class="col">
     
	<table class="table" style="color:#FFF; width:80%; margin:auto;">
  <thead>
    <tr>
      <th scope="col">Sr. No</th>
      <th scope="col">Full Name</th>
      <th scope="col">Email</th>
      <th scope="col">Phone number</th>
	  <th scope="col">age</th>
	  <th scope="col">sex</th>
	  <th scope="col">specialization</th>
	  <th scope="col">degree</th>
	  <th scope="col">dob</th>
	  <th scope="col">address</th>
	  <th scope="col">date</th>
	  <th scope="col">time</th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
  
  <?php
	$registration_data = array();
	$registration_data = $db->get_all_registration_record();
	
	if(!empty($registration_data))
	{
		$counter = 0;
		foreach($registration_data as $row)
		{
			$id = $registration_data[$counter][0];
			$name = $registration_data[$counter][1];
			$email = $registration_data[$counter][2];
			$phone = $registration_data[$counter][3];
			$age = $registration_data[$counter][4];
			$sex = $registration_data[$counter][5];
			$specialization= $registration_data[$counter][6];
			$degree = $registration_data[$counter][7];
			$dob = $registration_data[$counter][8];
			$address = $registration_data[$counter][9];
			$date=$registration_data[$counter][10];
			$time=$registration_data[$counter][11];
			
		?>
			<tr>
			  <td scope="row"><?php echo $counter + 1; ?></td>
			 
			  <td><?php echo $name?></td>
			  <td><?php echo $email ?></td>
			  <td><?php echo $phone ?></td>
			  <td><?php echo $age?></td>
			  <td><?php echo $sex ?></td>
			  <td><?php echo $specialization ?></td>
			  <td><?php echo $degree ?></td>
			  <td><?php echo $dob ?></td>
			  <td><?php echo $address ?></td>
			  <td><?php echo $date ?></td>
			  <td><?php echo $time ?></td>
			 
			  <td>
				<a href="report_doc.php?delete_id=<?php echo $id; ?>">Delete</a>
			  </td>
			</tr>
		<?php
			$counter++;
		}
	}
  ?>
  
  </tbody>
</table>
	 
    </div>
    
 </div>
  



</body>
</html>