<?php
include("settings.inc");
// Insert row
$stmt = $conn->prepare("UPDATE `accounts` SET `value` = ? WHERE `account` = 'savings';");

$redraw = $_GET['redraw'];
$stmt->bind_param("s", $redraw);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: settings.php");
?>
