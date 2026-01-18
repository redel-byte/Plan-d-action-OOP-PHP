<?php

require_once 'University.php';

echo "SYSTÈME DE GESTION UNIVERSITAIRE\n";

$uni = new University("OFPPT", "Casablanca");
$uni->register();

echo "\n";

$php = $uni->addSubject("PHP101", "PHP Avancé", 3);
$js = $uni->addSubject("JS101", "JavaScript", 3);
$db = $uni->addSubject("DB201", "Bases de Données", 4);
$algo = $uni->addSubject("ALG101", "Algorithmique", 2);

echo "\n";

$etudiant1 = $uni->addStudent("E001", "Ahmed");
$etudiant2 = $uni->addStudent("E002", "Fatima");
$etudiant3 = $uni->addStudent("E003", "Karim");
$etudiant4 = $uni->addStudent("E004", "Leila");

echo "\n";

echo "INSCRIPTIONS AUX MATIÈRES";
$uni->enrollStudent("E001", "PHP101");
$uni->enrollStudent("E001", "JS101");
$uni->enrollStudent("E001", "DB201");

$uni->enrollStudent("E002", "PHP101");
$uni->enrollStudent("E002", "ALG101");

$uni->enrollStudent("E003", "JS101");
$uni->enrollStudent("E003", "DB201");
$uni->enrollStudent("E003", "ALG101");

$uni->enrollStudent("E004", "PHP101");
$uni->enrollStudent("E004", "JS101");
$uni->enrollStudent("E004", "DB201");
$uni->enrollStudent("E004", "ALG101");

echo "\n";

echo "=== RAPPORT COMPLET ===\n";

$uni->displayAllStudents();

echo "\n";

$uni->displayAllSubjects();

echo "\n";

echo "=== ÉTUDIANTS PAR MATIÈRE ===\n";
$uni->displayStudentsBySubject("PHP101");
echo "\n";
$uni->displayStudentsBySubject("JS101");

echo "\n";


echo "=== DÉMONSTRATION COMPOSITION ===\n";
echo "L'université " . $uni->getName() . " possède " . count($uni->getAllStudents()) . " étudiants.\n";
echo "Si on détruit l'université, ses étudiants seront aussi détruits.\n";

echo "\n=== DÉMONSTRATION AGRÉGATION ===\n";
echo "Les matières existent indépendamment des étudiants.\n";
echo "Exemple: La matière 'PHP Avancé' a " . count($php->getStudents()) . " étudiants,\n";
echo "mais elle existerait même sans eux.\n";

echo "\n";

echo "=== CALCUL DES CRÉDITS ===\n";
$ahmed = $uni->getStudent("E001");
if ($ahmed) {
    echo "Total crédits pour Ahmed: " . $ahmed->getTotalCredits() . "\n";
    $ahmed->displaySubjects();
}

echo "\n";

$leila = $uni->getStudent("E004");
if ($leila) {
    echo "Total crédits pour Leila: " . $leila->getTotalCredits() . "\n";
    $leila->displaySubjects();
}

echo "\n";

echo "=== FONCTIONNALITÉS SUPPLÉMENTAIRES ===\n";

function findStudentById($university, $studentId) {
    $student = $university->getStudent($studentId);
    if ($student) {
        echo "Étudiant trouvé: " . $student->getName() . "\n";
        return $student;
    } else {
        echo "Étudiant non trouvé.\n";
        return null;
    }
}

function displayStudentSubjectsDetails($student) {
    echo "\nDétails des matières pour " . $student->getName() . ":\n";
    foreach ($student->getSubjects() as $subject) {
        echo "- " . $subject->getTitle() . " (" . $subject->getCode() . ") - " . 
             $subject->getCredits() . " crédits\n";
    }
}

findStudentById($uni, "E002");
findStudentById($uni, "E999");

$fatima = $uni->getStudent("E002");
if ($fatima) {
    displayStudentSubjectsDetails($fatima);
}

echo "FIN DU PROGRAMME";
