<?php
include("settings.inc");
// Insert row
$stmt = $conn->prepare("DELETE FROM `budget` WHERE `id` = ?;");

$tx = $_GET['tx'];
$stmt->bind_param("i", $tx);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: list.php?acc=".$_GET['acc']);
?>
