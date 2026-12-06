<?php

date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$username = "root";
$password="";
$dbname = "webdailyjournal";

//create connection
$conn = new mysqli($servername, $username, $password, $dbname);

//cek connection
if( $conn->connect_error ){
    die("connection failed: ". $conn->connect_error);

}

echo"connected successfully<hr>";

?>