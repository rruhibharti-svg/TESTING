<?php
session_start();
require "db.php";
if(!isset($_SESSION['admin'])) exit;

if(isset($_POST['create'])){
$k=$_POST['key_code'];
$d=$_POST['max_devices'];
$days=$_POST['days'];
$exp=date("Y-m-d H:i:s",strtotime("+$days days"));
$conn->query("INSERT INTO keys_table VALUES(null,'$k','$d','$exp')");
}

if(isset($_GET['del'])){
$conn->query("DELETE FROM keys_table WHERE id=".$_GET['del']);
}
header("Location: admin.php");
