<?php

$host="localhost";
$user="root";
$pass="";
$db="salary_system_db";

$conn=mysqli_connect(
$host,
$user,
$pass,
$db
);

if(!$conn)
{
die("Connection Failed");
}

?>