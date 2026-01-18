<?php
abstract class AbstractUniversity {
    abstract public function register();
    abstract public function addSubject($code, $title, $credits);
    abstract public function addStudent($studentId, $name);
    abstract public function enrollStudent($studentId, $subjectCode);
    abstract public function displayAllStudents();
    abstract public function displayStudentsBySubject($subjectCode);
}
