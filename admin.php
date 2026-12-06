<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//check jika belum ada user yang login arahkan ke halaman 
if(!isset($_SESSION['username'])){
    header("location:login.php");
}

echo"selamatdatang".$_SESSION["username"];
echo"<br><a href='logout.php'>logout</a>";
?>