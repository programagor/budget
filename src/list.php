<?php include("head.inc"); ?>
<h1>Transactions in <?=$_GET['acc']?></h1>
<a href="/">&lt; Back to all accounts</a>
<table>
<tr><th>Date</th><th>Amount</th><th>Comment</th><th>Actions</th></tr>
<?php
$stmt = $conn->prepare("SELECT `id`,`date`,`amount`,`comment` FROM `budget` WHERE `account`=? ORDER BY `date` DESC;");
$acc = $_GET['acc'];
$stmt->bind_param("s", $acc);
$stmt->execute();
$res = $stmt->get_result();
while($tr = $res->fetch_assoc())
{
	$d = new DateTime($tr['date']);
	$d->setTimeZone(new DateTimeZone("Australia/Hobart"));
?>

	<tr><td><?=$d->format('D d M Y')?></td><td class="<?=$tr['amount']>0?"positive":"negative"?>_balance" style="text-align: right;"><?=$tr['amount']?></td><td><?=$tr['comment']?></td><td><a href="delete_transaction.php?acc=<?=$_GET['acc']?>&tx=<?=$tr['id']?>">Delete</a></td></tr>

<?php
}
?>
</table>
<?php include("tail.inc");?>
