<?php
require "db.php";
require "functions.php";

$id = $_GET["id"];

deleteStudent($sql, $id);

header("Location: index.php");
exit;

?>
