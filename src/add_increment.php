<?php

include("settings.inc");
// Insert row
$stmt = $conn->prepare("INSERT INTO `increments` (`account`, `increment`) VALUES (?, ?);");

$account = $_GET['account'];
$increment = $_GET['amount'];
$stmt->bind_param("ss", $account,$increment);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: settings.php");
?>
