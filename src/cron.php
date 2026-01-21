<?php
include("settings.inc");

if($_GET["orig"] == "sutayta-user-cron")
{
$sql = "SELECT `account`,`increment` FROM `increments`";
$result = $conn->query($sql);
while($increment=$result->fetch_assoc())
{
// Insert row
$stmt = $conn->prepare("INSERT INTO `budget` (`id`, `date`, `amount`, `comment`, `account`) VALUES (NULL, NULL, ?, ?, ?);");

$amount = $increment['increment'];
$comment = "Semimonthly increment";
$account = $increment['account'];
$stmt->bind_param("sss", $amount,$comment,$account);
$stmt->execute();
$stmt->close();
}
}
$conn->close();
?>
