
            <div class="w3-agile-logo">
                  <div class=" head-wl">
                        <div class="agileinfo-social-grids">
                              <ul>
                                    <li><a href=""><span
                                                      class="fa fa-facebook"></span></a></li>
                                    <li><a href=""><span
                                                      class="fa fa-twitter"></span></a></li>
                                    <li><a href=""><span
                                                      class="fa fa-rss"></span></a></li>
                                    
                              </ul>
                        </div>
                        <div class="w3-header-top-right">
                              <div class="email-right">
                                    <p><span class="fa fa-envelope" aria-hidden="true"></span> <a
                                                href="mailto:mail@smarthealthcare.com" class="info"> info@shc.com</a></p>

                              </div>
                              <div class="w3-header-top-right-text">

                                    <p><span class="fa fa-phone" aria-hidden="true"></span> 9878574885</p>
                              </div>
                              <div class="clearfix"> </div>
                        </div>
                        <div class="clearfix"> </div>
                  </div>
            </div>
            <div class="header-w3layouts">

                  <!-- Navigation -->
                  <nav class="navbar navbar-default navbar-fixed-top">
                        <div class="navbar-header page-scroll" style="width:100%; text-align:center;">
                              <button type="button" class="navbar-toggle" data-toggle="collapse"
                                    data-target=".navbar-ex1-collapse">
                                    <span class="sr-only"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                              </button>



                              <a href="index.php"><h1 style="text-align:center; width:100%;  display:inline-table; COLOR:ORANGERED; text-shadow:1px 1px #FFF; font-size:50px;">Smart Health Care</h1></a>
                        </div>
                        <!-- Collect the nav links, forms, and other content for toggling -->
						
<style>
ul li a
{
	font-size:14px !important;
	letter-spacing:0px;
	margin:0px !important;
	color:#22EA5F !important;
	font-weight:bold !important;
	padding:0px 5px !important;
	border-right:1px dashed #CCC;
}
</style>
<br /><br />
	<div class="collapse navbar-collapse navbar-ex1-collapse" style="margin-top:25px;">
		  <ul class="nav navbar-nav navbar-left">
				<li class="hidden">
				<a class="page-scroll" href="index.php"></a></li>
				<li><a class="page-scroll" href="index.php">Home</a></li>
				
				<li><a class="page-scroll scroll" href="about-us.php">About Us</a></li>
				
				<li><a class="page-scroll scroll" href="contact.php">Contact Us</a></li>
				
				<li><a class="page-scroll scroll" href="hospitals.php">Hospitals</a></li>
				
				<?php
				if(isset($_SESSION['patient_login_id']))
				{
				?>
				<li><a class="page-scroll" href="dashboard.php">Dashboard</a></li>
				<li><a class="page-scroll scroll" href="view-diet.php">View Diet Plans</a>
				</li>
				<li><a class="page-scroll scroll" href="view-excercises.php">View Excercises</a>
				</li>
				<li><a class="page-scroll scroll" href="patient-login.php?logout">Logout</a></li>
				<?php
				}
				else if(isset($_SESSION['doctor_login_id']))
				{
				?>
				<li><a class="page-scroll" href="dashboard.php">Dashboard</a></li>
				<li><a class="page-scroll scroll" href="exercise.php">Add Exercise</a></li>
				<li><a class="page-scroll scroll" href="diet.php">Add Diet Plans</a></li>
				<li><a class="page-scroll scroll" href="exercise-report.php">Exercise Report</a></li>
				
				<li><a class="page-scroll scroll" href="diet-report.php">Diet Report</a>
				</li>
					<li><a class="page-scroll scroll" href="view-diet.php">View Diet Plans</a>
				</li>
				<li><a class="page-scroll scroll" href="view-excercises.php">View Excercises</a>
				</li>
				<li><a class="page-scroll scroll" href="doctor-login.php?logout">Logout</a></li>
				<?php
				}
				else if(isset($_SESSION['admin_login_id']))
				{
				?>
				<li><a class="page-scroll" href="dashboard.php">Dashboard</a></li>
				<li><a class="page-scroll scroll" href="report_doc.php">Doc Report</a></li>
				<li><a class="page-scroll scroll" href="report_user.php">User Report</a></li>
				
				<li><a class="page-scroll scroll" href="add-hospitals.php">Add Hospital</a></li>
				
				<li><a class="page-scroll scroll" href="hospital-report.php">Hospital Report</a></li>
				
				<li><a class="page-scroll scroll" href="admin-login.php?logout">Logout</a></li>
				
				
				<?php
				}
				else
				{
				?>
				<li><a class="page-scroll scroll" href="register-doc.php">Doctor's Reg.</a></li>
				<li><a class="page-scroll scroll" href="doctor-login.php">Doctor Login</a></li>
				<li><a class="page-scroll scroll" href="register-patient.php">Patients Reg.</a></li>
				<li><a class="page-scroll scroll" href="patient-login.php">Patient Login</a></li>
				<li><a class="page-scroll scroll" href="admin-login.php">Admin</a></li>
				
				<?php	
				}
				?>
		  </ul>
	</div>




                  </nav>

            </div>
