<?php include("head.inc"); ?>
<a href="/">&lt; Back to all accounts</a>
<h2>Semimonthly increments</h2>
<p>Actioned on the 1st and 16th day every month</p>
<table>
<tr><th>Account</th><th>Increment</th></tr>

<?php
// Get balance of Splurge
$sql = "SELECT `account`,`increment` FROM `increments`;";
if (!$result = $conn->query($sql)) {
	echo "Errno: " . $conn->errno . "\n";
	exit;
}
$total=0;
while ($acc = $result->fetch_assoc()) {
	$total+=$acc['increment'];
?>
<form action="update_increment.php" method="get">
<input type="hidden" name="acc" value="<?=$acc['account']?>">
<tr><td><?=$acc['account']?></td><td><input type="number" name="amount" value="<?=$acc['increment']?>" step="0.01" /><input type="submit" value="Update" /><a href="delete_increment.php?acc=<?=$acc['account']?>">Delete</a></td></tr>
</form>
<?php
}
?>

<form action="add_increment.php" method="get">
<tr><td><input type="text" name="account" /></td><td><input type="number" name="amount" step="0.01" /><input type="submit" value="New" /></td></tr>
</form>
</table>
<p>Total increments per month: <?=$total*2?></p>
<h2>New account</h2>
<form action="add.php">
<table>
<tr><th>Name</th><td><input type="text" name="acc" /></td></tr>
<tr><th>Initial amount</th><td><input type="number" name="amount" step="0.01" /></td></tr>
</table>
<input type="submit" name="action" value="New" />
</form>
<h2>Delete account</h2>
<p class="negative_balance">Warning! This action cannot be undone.</p>
<form action="delete_account.php" method="get">
<select name="acc">
<?php
$sql = "SELECT DISTINCT `account` FROM `budget`";
$result = $conn->query($sql); 
while($acc = $result->fetch_assoc())
{
?>
	<option value="<?=$acc['account']?>"><?=$acc['account']?></option>
<?php
}
?>
</select>
<input type="submit" value="Delete">
</form>
<h2>Savings</h2>
<?php
$sql = "SELECT `value` FROM `accounts` WHERE `account` = 'savings';";
$result = $conn->query($sql);
$redraw = $result->fetch_assoc();
?>
<form action="update_redraw.php" method="get">
<input type="number" name="redraw" step="0.01" value="<?=$redraw['value']?>" /><input type="submit" value="Update" />
</form>
<?php include("tail.inc");?>
