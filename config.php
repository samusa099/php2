<?php
/* Database credentials are read from environment variables.
   Set DB_SERVER, DB_USERNAME, DB_PASSWORD and DB_NAME before running. */
define('DB_SERVER', getenv('DB_SERVER') ?: 'localhost');
define('DB_USERNAME', getenv('DB_USERNAME') ?: 'root');
$db_password = getenv('DB_PASSWORD');
if ($db_password === false) {
    die('ERROR: Set the DB_PASSWORD environment variable (it may be empty for a local root login).');
}
define('DB_PASSWORD', $db_password);
define('DB_NAME', getenv('DB_NAME') ?: 'login_system');
 
/* Attempt to connect to MySQL database */
$conection_db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($conection_db === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>