<?php
session_start();
require "db.php";
$PASS="XIRUS007";

if(isset($_POST['pass']) && $_POST['pass']===$PASS){
$_SESSION['admin']=true;
}

if(!isset($_SESSION['admin'])):
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div id="entry"><div class="entry-text">XIRUS MODZ ADMIN</div></div>
<div class="card">
<div class="brand">ADMIN LOGIN</div>
<form method="post">
<input type="password" name="pass" placeholder="PASSWORD">
<button>LOGIN</button>
</form>
</div>
</body>
</html>
<?php exit; endif;

$keys=$conn->query("SELECT * FROM keys_table ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>

<div class="card">
<div class="brand">XIRUS MODZ – ADMIN</div>

<form action="admin_actions.php" method="post">
<input name="key_code" placeholder="KEY">
<input name="max_devices" type="number" placeholder="DEVICES">
<input name="days" type="number" placeholder="DAYS">
<button name="create">CREATE KEY</button>
</form>

<table>
<tr><th>ID</th><th>KEY</th><th>EXPIRY</th><th>DEL</th></tr>
<?php while($k=$keys->fetch_assoc()): ?>
<tr>
<td><?=$k['id']?></td>
<td><?=$k['key_code']?></td>
<td><?=$k['expiry']?></td>
<td><a href="admin_actions.php?del=<?=$k['id']?>" style="color:red">X</a></td>
</tr>
<?php endwhile; ?>
</table>

<form action="logout.php"><button>LOGOUT</button></form>
<div class="footer">Powered by Xirus Modz</div>
</div>

</body>
</html>
