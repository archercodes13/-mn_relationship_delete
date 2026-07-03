<?php
require "db.php";
require "functions.php";

$id = $_GET["id"];

deleteSubject($sql, $id);

header("Location: index.php");
exit;

?>
