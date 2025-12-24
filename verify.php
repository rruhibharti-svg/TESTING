<?php
require "db.php";
$key = $_POST['key'] ?? '';

$q = $conn->query("SELECT * FROM keys_table WHERE key_code='$key'");
if($q->num_rows){
$row=$q->fetch_assoc();
if(strtotime($row['expiry']) > time()){
echo "KEY ACTIVE";
}else echo "KEY EXPIRED";
}else echo "INVALID KEY";
