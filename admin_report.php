
<?php 
$var_full_name="";
$var_password="";
if(isset($_POST['login']))
{
	$var_full_name=$_POST['username'];
	
$var_password=$_POST['password'];
echo $var_full_name,$var_password;
}

?>
<html>
  <head>
    <meta charset="UTF-8">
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
		margin: 100 auto;
		
	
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
    </style>
  </head>
  <body>
  <div class="body" >
    <h1>Admin Login</h1>
    <form action="admin_report.php" method="POST">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
	  <center>
      <input type="submit" name="login" value="Login">
	  </center>
    </form>
	</div>
  </body>
</html>