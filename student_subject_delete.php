<?php
require "db.php";
require "functions.php";

$student_id = $_GET["student_id"];
$subject_id = $_GET["subject_id"];

deleteStudentSubject($sql, $student_id, $subject_id);

header("Location: student_subject.php?id=" . $student_id);
exit;

?>
