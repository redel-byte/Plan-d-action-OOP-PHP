<?php

class Subject {
    private $code;
    private $title;
    private $credits;
    private $students = []; 
    
    public function __construct($code, $title, $credits) {
        $this->code = $code;
        $this->title = $title;
        $this->credits = $credits;
    }
    
    public function getCode() {
        return $this->code;
    }
    
    public function getTitle() {
        return $this->title;
    }
    
    public function getCredits() {
        return $this->credits;
    }
    
    public function addStudent($student) {
        if (!in_array($student, $this->students, true)) {
            $this->students[] = $student;
            $student->enrollInSubject($this);
        }
    }
    
    public function getStudents() {
        return $this->students;
    }
    
    public function displayInfo() {
        echo "Matière: {$this->title} (Code: {$this->code}, Crédits: {$this->credits})\n";
    }
    
    public function displayEnrolledStudents() {
        echo "Étudiants inscrits à {$this->title}:\n";
        if (empty($this->students)) {
            echo "  Aucun étudiant inscrit.\n";
        } else {
            foreach ($this->students as $student) {
                echo "  - " . $student->getName() . " (ID: " . $student->getId() . ")\n";
            }
        }
    }
}
?>
