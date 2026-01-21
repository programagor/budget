<?php
include("settings.inc");
// Insert row
$stmt = $conn->prepare("UPDATE `increments` SET `increment` = ? WHERE `account` = ?;");

$account = $_GET['acc'];
$increment = $_GET['amount'];
$stmt->bind_param("ss", $increment,$account);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: settings.php");
?>
