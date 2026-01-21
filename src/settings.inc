<?php

if(!isset($_COOKIE["auth"])||$_COOKIE["auth"]!="1d93e3e96b2793944ad70828647f1bee1a8d0320dd717a49e5bba05409848caeaedefebe8e62e9458c874e8ca3703ef8ddbaa9ce9436593090f73a6077fc50bd")
{
	header("Location: login.php");
}
setcookie("auth",$_COOKIE["auth"],time()+60*60*24*365,"/","budget.mckay-bednar.net",true,true);

$servername = "mariadb";

$username = "budget";
$password = "b5c06b8f7a89323dbb11f833b9af71577ab36214807e07cd401817153b737f2d";

$conn = new mysqli($servername, $username, $password, "budget");

?>
