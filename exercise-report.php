<?php
	require_once('lib/class.php');
	$db = new project_class();
	
	if(isset($_GET['delete_id']))
	{
		$delete_id = $_GET['delete_id'];
		
		$db->delete_user_info($delete_id);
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
<br />
<br />
<br />
<br />
<div class="row">
    
    <h1 style="text-align:center; font-size:35px; color:#FFFFFF;">Excercise Report</h1>
	<br />
<br />
<br />

      <div class="row">
            <div class="col">
                  <table class="table" style="color:#FFF; width:80%; margin:auto;" border="1">
                        <thead>
                              <tr>
                                    <th scope="col">Sr. No</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Discription</th>
                                    <th scope="col">date</th>
                                    <th scope="col">time</th>
                              </tr>
                        </thead>
                        <tbody class="table-group-divider">

                              <?php
	$registration_data = array();
	$registration_data = $db->get_all_data();
	
	if(!empty($registration_data))
	{
		$counter = 0;
		foreach($registration_data as $row)
		{
			$id = $registration_data[$counter][0];
			$title = $registration_data[$counter][1];
			$discrip = $registration_data[$counter][2];
		
		?>
                              <tr>
                                    <td scope="row"><?php echo $counter + 1; ?></td>

                                    <td><?php echo $title?></td>
                                    <td><?php echo $discrip ?></td>

                                    <td>
                                          <a href="update-exe.php?update_id=<?php echo $id; ?>">Edit</a>
                                    </td>
                                    <td>
                                          <a href="exercise-report.php?delete_id=<?php echo $id; ?>">Delete</a>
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
