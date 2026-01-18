<?php

class Student {
    private $id;
    private $name;
    private $subjects = [];
    
    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
    }
    
    public function getId() {
        return $this->id;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function enrollInSubject($subject) {
        if (!in_array($subject, $this->subjects, true)) {
            $this->subjects[] = $subject;
        }
    }
    
    public function getSubjects() {
        return $this->subjects;
    }
    
    public function getTotalCredits() {
        $total = 0;
        foreach ($this->subjects as $subject) {
            $total += $subject->getCredits();
        }
        return $total;
    }
    
    public function displayInfo() {
        echo "Étudiant: {$this->name} (ID: {$this->id})\n";
        echo "Total crédits: " . $this->getTotalCredits() . "\n";
    }
    
    public function displaySubjects() {
        echo "Matières de {$this->name}:\n";
        if (empty($this->subjects)) {
            echo "  Aucune matière inscrite.\n";
        } else {
            foreach ($this->subjects as $subject) {
                echo "  - " . $subject->getTitle() . " (" . $subject->getCredits() . " crédits)\n";
            }
        }
    }
}
