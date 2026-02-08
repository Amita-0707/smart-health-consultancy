<html>
<head>
<link rel="stylesheet" type="text/css" href="css/bootstrap.css"></link>
<link rel="stylesheet" type="text/css" href="css/bootstrap-grid.min.css"></link>
<script type="text/javascript" src="js1\bootsrap.min.js"></script>
<script type="text/javascript" src="js1\bootstrap.bundle.js"></script>


<title>Fit-med</title>
<style>
.create
{
font-family:cambria;
font-size:14px;
font-style:italic;
color:000000;
padding:10px;
margin:20px;
}
.create:hover
{
color:#006699;
text-decoration:none;
}

</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary" style="padding:1px">
<img src="images\smart.jpeg" style="height:100px" />
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
	  <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Creat Account
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="register-doc.php">For Doctor</a>
			<a class="dropdown-item" href="register-patient.php">For Patient</a></li>
           
            
          </ul>
        </li>
        
		<li class="nav-item">
          <a class="nav-link active" aria-current="page" href="contact.php">Contact Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">About Us</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Login
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="admin-login.php">Admin Login</a></li>
           
            
          </ul>
        </li>
        <li class="nav-item">
          
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images\Slide1.webp" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
	  <font color="black">
        <h5>Click here to</h5>
        </font>
	<a href="download.php" class="btn btn-danger">Download</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images\slide2.webp" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Click here to</h5>
        
		<a href="download.php" class="btn btn-danger">Download</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images\slide4.jpeg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Click here to</h5>
        
		<a href="download." class="btn btn-danger">Download</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

</body>

</html>