<?php
// this file contain database configuration assuming username=root pass=blank
define('DB_SERVER','');
define('DB_USERNAME','root');
define('DB_PASSWORD','');
define('DB_NAME','odop');
//try connecting to the database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
//Check the connection
if($conn == false){
    dir('Error: Cannot connect');
}
?>