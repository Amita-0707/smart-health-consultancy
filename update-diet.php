<?php
require_once('lib/class.php');
$db = new project_class();


if (isset($_GET['update_id'])) {
      $update_id = $_GET['update_id'];
      $_SESSION['update_id'] = $update_id;
      //$success_msg = 1;
}
$update_id = $_SESSION['update_id'];


$flag = 0;
$contact_no_error = "";
$image_error = "";
$succ_flag = 0;
$discrip=""; 
$title = "";
//$flat_floor_no = "";
$user_id = "";
//$update_id ="";
if (isset($_POST['submit'])) {


      $title = $_POST['title'];
      $discrip = $_POST['discrip'];
    
      if ($flag == 0) {

            if($db->update_user_info_diet($title, $discrip, $update_id))
			{
$succ_flag = 1;
?>
<script>
alert("Diet Updated successfully");
</script>
<?php
}
            $success_msg = 1;
      }
}
$registration_data = array();
$registration_data = $db->get_scrap_update_data_diet($update_id);

if (!empty($registration_data)) {
      $title = $registration_data[1];
      $discrip = $registration_data[2]; 
      // $res_date = $registration_data[3];
      // $res_time = $registration_data[4];
}


?>
<!DOCTYPE html>
<html lang="en">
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

      <title>Diet</title>
      <!-- custom-theme -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta name="keywords" content="Health Appointment Form Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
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

</head>
<!-- body starts -->
<style>
.register-form {
      width: 700px;
}

</style>

<body>

<div class="banner-w3" id="home" style="background-image:url('images/1/back.jpg') !important; background-size:100% 100%; min-height:100%;">


<?php
require_once('header.php');
?>
      <!-- section -->
      <section class="register">
            <?php
            //require_once('header.php');
            ?>

            <br />
            <br />
            <br />
            <div class="register-full">
                  <div class="register-right">
                        <div class="register-in">
                              <h1>Diet</h1>

                              <div class="register-form" style="align-items:center ;">
                                    <form action="#" method="post">
                                          <div class="fields-grid">
                                               
                                                <div class="col-sm-12 col-md-12 col-lg-12 form-group mb-12">
                                                      
                                                      <div class="input-group-icon input-group-icon-left  set-row">
                                                            <span class="input-icon input-icon-left"><i
                                                                        class="fas fa-user"></i></span>
                                                            <input type="text" name="title"
                                                                  class="form-control form-control-air" style="color:#FFF !important;"
                                                                  value="<?php echo $title; ?>" required />
                                                      </div>
                                                </div>
                                                <div class="col-sm-12 col-md-12 col-lg-12 form-group mb-12">
                                                      <!-- <label class="form-group mb-4 set-row label_marg"><b>Enter
                                                                  Disriptionc</b></label> -->
                                                      <div class="input-group-icon input-group-icon-left  set-row">
                                                            <span class="input-icon input-icon-left"><i
                                                                        class="fas fa-user"></i></span>
                                                            <textarea rows="7" cols="50" type="text" name="discrip"
                                                                  class="form-control form-control-air" value=""
                                                                  placeholder="Enter discription"
                                                                  required><?php echo $discrip; ?></textarea>
                                                      </div>
                                                </div>

                                                <input type="submit" name="submit" value="SUBMIT">
                                                <div class="clear"> </div>
                                          </div>
                                          <center><a href="diet-report.php" style="color:red;font-weight:bold;">Back
                                                      To List</a></center>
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
      <!-- //Calendar -->
      </script>
    

</body>
<!-- //body ends -->

</html>
