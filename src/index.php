<?php include("head.inc"); ?>
<h2>Balances</h2>
<table>
<tr><th>Account</th><th>Balance</th><th>List</th></tr>
<?php
$sql = "SELECT `account`,SUM(`amount`) AS `amount` FROM `budget` GROUP BY `account`;";
if (!$result = $conn->query($sql)) {
	echo "Errno: " . $conn->errno . "\n";
	exit;
}
if ($result->num_rows === 0) {
	echo "No rows returned!";
	exit;
}
$total=0;
$negative=0;
while ($acc = $result->fetch_assoc()) {
	$total+=$acc['amount'];
	$negative+=($acc['account'][0]!='_'&&$acc['amount']<0)?1:0;
	if($acc['account'][0]!='_'||isset($_GET['all'])){
?>
		<tr><td><?=$acc['account']?></td><td class="<?=$acc['amount']>0?"positive":"negative"?>_balance" style="text-align:right;"><?=$acc['amount']?></td><td style="text-align: center;"><a href="list.php?acc=<?=$acc['account']?>">&gt;&gt;</a></td></tr>
<?php
}}
?>
</table>
<h2>New expense</h2>
<form action="add.php" method="get">
<table>
<tr><th>Account</th><td><select name="acc">
<?php
$sql = "SELECT DISTINCT `account` FROM `budget`;";
$result = $conn->query($sql);
while($acc = $result->fetch_assoc())
{if($acc['account'][0]!='_'||isset($_GET['all'])){
?>
	<option value="<?=$acc['account']?>"><?=$acc['account']?></option>
<?php
}}
?>
</select></td><tr>
<tr><th>Amount</th><td><input type="number" name="amount" step="0.01" /></td></tr>
<tr><th>Comment</th><td><input type="text" name="comment" /></td></tr>
</table>
<input type="submit" value="Add" />
</form>
<h2><a href="settings.php">Settings</a></h2>
<h2>Sanity check:</h2>
<?php
$sql = "SELECT `value` FROM `accounts` WHERE `account` = 'savings';";
$result = $conn->query($sql);
$redraw = $result->fetch_assoc();
$excess = $redraw['value'] - $total;
?>
<ul><li>At least <b><?=$total?></b> available in Savings? <span class="<?=$excess>=-0.005?"positive":"negative"?>_balance">[<?=$excess>=-0.005?"YES":"NO"?>]</span><ul><li>Another <b><?=abs(round($excess,2))?></b> <?php if($excess>0){?>available<?php }else{ ?>required<?php } ?> in Savings.</li></ul></li>
<li>At least <b>4000.00</b> available in Daily? <span class="negative_balance">[NO]</span></li>
<li>All balances positive? <span class="<?=$negative>0?"negative":"positive"?>_balance">[<?=$negative>0?"NO":"YES"?>]</span></li></ul>
<?php include("tail.inc");?>
