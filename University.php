<?php

require_once 'AbstractUniversity.php';
require_once 'Student.php';
require_once 'Subject.php';

class University extends AbstractUniversity {
    private $name;
    private $location;
    private $students = [];
    private $subjects = [];
    
    public function __construct($name, $location) {
        $this->name = $name;
        $this->location = $location;
    }
    
    public function register() {
        echo "Université {$this->name} à {$this->location} enregistrée avec succès!\n";
    }
    
    public function addSubject($code, $title, $credits) {
        $subject = new Subject($code, $title, $credits);
        $this->subjects[$code] = $subject;
        echo "Matière ajoutée: {$title}\n";
        return $subject;
    }
    
    public function addStudent($studentId, $name) {
        $student = new Student($studentId, $name);
        $this->students[$studentId] = $student;
        echo "Étudiant inscrit: {$name} (ID: {$studentId})\n";
        return $student;
    }
    
    public function enrollStudent($studentId, $subjectCode) {
        if (isset($this->students[$studentId]) && isset($this->subjects[$subjectCode])) {
            $student = $this->students[$studentId];
            $subject = $this->subjects[$subjectCode];
            
            $student->enrollInSubject($subject);
            $subject->addStudent($student);
            
            echo "Étudiant {$student->getName()} inscrit à {$subject->getTitle()}\n";
            return true;
        }
        echo "Erreur: Étudiant ou matière non trouvé.\n";
        return false;
    }
    
    public function displayAllStudents() {
        echo "TOUS LES ÉTUDIANTS DE {$this->name}";
        if (empty($this->students)) {
            echo "Aucun étudiant inscrit.\n";
        } else {
            foreach ($this->students as $student) {
                $student->displayInfo();
                echo "---\n";
            }
        }
    }
    
    public function displayStudentsBySubject($subjectCode) {
        if (isset($this->subjects[$subjectCode])) {
            $this->subjects[$subjectCode]->displayEnrolledStudents();
        } else {
            echo "Matière non trouvée.\n";
        }
    }
    
    public function displayAllSubjects() {
        echo "TOUTES LES MATIÈRES";
        foreach ($this->subjects as $subject) {
            $subject->displayInfo();
        }
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function getLocation() {
        return $this->location;
    }
    
    public function getStudent($studentId) {
        return $this->students[$studentId] ?? null;
    }
    
    public function getSubject($subjectCode) {
        return $this->subjects[$subjectCode] ?? null;
    }
    
    public function getAllStudents() {
        return $this->students;
    }
    
    public function getAllSubjects() {
        return $this->subjects;
    }
}
