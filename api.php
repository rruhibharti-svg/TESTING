<?php
require "db.php";
$key = $_GET['key'] ?? '';
$q = $conn->query("SELECT * FROM keys_table WHERE key_code='$key'");
echo $q->num_rows ? "OK" : "FAIL";
