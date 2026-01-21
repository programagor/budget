<?php
include("settings.inc");
// Insert row
$stmt = $conn->prepare("DELETE FROM `increments` WHERE `account` = ?;");

$account = $_GET['acc'];
$stmt->bind_param("s", $account);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: settings.php");
?>
