<?php
$connect= mysql_connect("localhost","root","","banket");

if (connect) {
	die("Ошибка подключения к базе данных");
}

session_start();
?>