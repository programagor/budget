<?php
setcookie("auth",hash("sha3-512",$_POST['password']),time()+60*60*24*365,"/","budget.mckay-bednar.net",true,true);
header("Location: /");
?>
