<?php
session_start();

$_SESSION["name"] = $_POST["name"];
$_SESSION["matric"] = $_POST["matric"];
$_SESSION["class"] = $_POST["class"];
$_SESSION["phone"] = $_POST["phone"];
$_SESSION["email"] = $_POST["email"];
?>

<html>
<body>

<h2>Data Saved!</h2>

<a href="papar.php">View Biodata</a>

</body>
</html>