<?php
require "db.php";
require "functions.php";

$students = getStudents($sql);
$subjects = getSubjects($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>M:N delete</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <h1>M:N relation delete demo</h1>

    <p class="info">
        One student can have many subjects and one subject can have many students.
        The connection table is <strong>student_subject</strong>.
    </p>

    <h2>Students</h2>

    <div class="grid">
        <?php foreach($students as $student): ?>
            <div class="card">
                <h2><?= $student["name"] ?></h2>

                <div class="edit">
                    <a href="student_subject.php?id=<?= $student["id"] ?>">
                        Subjects
                    </a>
                </div>

                <div class="delete">
                    <a href="student_delete.php?id=<?= $student["id"] ?>">
                        Delete student
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Subjects</h2>

    <div class="grid">
        <?php foreach($subjects as $subject): ?>
            <div class="card">
                <h2><?= $subject["name"] ?></h2>

                <div class="delete">
                    <a href="subject_delete.php?id=<?= $subject["id"] ?>">
                        Delete subject
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
