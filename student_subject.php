<?php
require "db.php";
require "functions.php";

$id = $_GET["id"];

$student = getStudent($sql, $id);
$subjectsByStudent = getSubjectsByStudent($sql, $id);
$subjects = getSubjects($sql);

if($_SERVER["REQUEST_METHOD"] == "POST") {
    addStudentSubject($sql, $id, $_POST["subject_id"]);
    header("Location: student_subject.php?id=" . $id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student subjects</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <h1><?= $student["name"] ?></h1>

    <p class="info">
        This page adds and removes rows in the connection table.
        It does not create a new student or a new subject.
    </p>

    <h2>Enrolled subjects</h2>

    <div class="grid">
        <?php foreach($subjectsByStudent as $subject): ?>
            <div class="card">
                <h2><?= $subject["name"] ?></h2>

                <div class="delete">
                    <a href="student_subject_delete.php?student_id=<?= $id ?>&subject_id=<?= $subject["id"] ?>">
                        Remove relation
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Add subject to student</h2>

    <form method="post">
        <select name="subject_id">
            <?php foreach($subjects as $subject): ?>
                <option value="<?= $subject["id"] ?>">
                    <?= $subject["name"] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="add" type="submit">Add</button>
    </form>

    <a class="back" href="index.php">Back</a>
</div>

</body>
</html>
