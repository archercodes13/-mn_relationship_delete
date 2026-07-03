<?php

function getStudents($sql) {
    return $sql->query("SELECT * FROM student ORDER BY name")->fetchAll();
}

function getStudent($sql, $id) {
    $stmt = $sql->prepare("SELECT * FROM student WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getSubjects($sql) {
    return $sql->query("SELECT * FROM subject ORDER BY name")->fetchAll();
}

function getSubjectsByStudent($sql, $student_id) {
    $stmt = $sql->prepare("SELECT subject.*
                           FROM subject
                           JOIN student_subject ON subject.id = student_subject.subject_id
                           WHERE student_subject.student_id = ?
                           ORDER BY subject.name");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
}

function addStudentSubject($sql, $student_id, $subject_id) {
    $stmt = $sql->prepare("INSERT IGNORE INTO student_subject (student_id, subject_id) VALUES (?, ?)");
    $stmt->execute([$student_id, $subject_id]);
}

function deleteStudentSubject($sql, $student_id, $subject_id) {
    $stmt = $sql->prepare("DELETE FROM student_subject WHERE student_id = ? AND subject_id = ?");
    $stmt->execute([$student_id, $subject_id]);
}

function deleteStudent($sql, $id) {
    $stmt = $sql->prepare("DELETE FROM student_subject WHERE student_id = ?");
    $stmt->execute([$id]);

    $stmt = $sql->prepare("DELETE FROM student WHERE id = ?");
    $stmt->execute([$id]);
}

function deleteSubject($sql, $id) {
    $stmt = $sql->prepare("DELETE FROM student_subject WHERE subject_id = ?");
    $stmt->execute([$id]);

    $stmt = $sql->prepare("DELETE FROM subject WHERE id = ?");
    $stmt->execute([$id]);
}

?>
