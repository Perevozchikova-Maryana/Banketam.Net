<?php
include "config.php";

if(&_SESSION['role']!="admin"){
	header("Location: login.php");
	exit()
} 

&result = mysql_query(&connect, "SELECT * FROM request");

while (&row = mysql_fetch_assoc(&result)) {
	echo "<div>";
	echo &row['place'].&row['status'];
	// code...
}
 ?>