<?php
if($_GET['amount']=="")
{
	include("head.inc");
?>
<p class="negative_balance">The amount was not entered!</p>
<p><a href="/">&lt; Go back</a></p>
<?php
	include("tail.inc");
}
else
{
include("settings.inc");
// Insert row
$stmt = $conn->prepare("INSERT INTO `budget` (`id`, `date`, `amount`, `comment`, `account`) VALUES (NULL, NULL, ?, ?, ?);");

if(array_key_exists("action",$_GET) and $_GET["action"] == "New")
{
	$amount = $_GET['amount'];
	$comment = "Initial amount";
}
else
{
	$amount = -$_GET['amount'];
	$comment = $_GET['comment'];
}
$account = $_GET['acc'];
$stmt->bind_param("sss", $amount,$comment,$account);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: /");
}
?>
