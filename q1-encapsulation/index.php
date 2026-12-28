<?php
declare(strict_types=1);
// Name: Samuel Adriel Papa Tettey | Student ID: 22441358 | Question 1

require __DIR__ . '/StudentRecord.php';
$record = new StudentRecord('12345678', ' Ama Mensah ');
foreach ([['DCIT 201',82],['MATH 201',76],['PHYS 201',101],['DCIT 201',90],['bad',50]] as [$code,$score]) {
    echo "$code $score: " . ($record->addScore($code,$score) ? 'added' : 'rejected') . PHP_EOL;
}
echo $record->getName() . " | Courses: " . $record->getCourseCount() . " | Average: " . $record->getAverage() . PHP_EOL;
echo "Grades: " . $record->getGrade('DCIT 201') . ', ' . $record->getGrade('MATH 201') . ', ' . $record->getGrade('XXXX 000') . PHP_EOL;
try { $record->setName('  '); } catch (InvalidArgumentException $e) { echo $e->getMessage() . PHP_EOL; }
try { var_dump($record->scores); } catch (Error $e) { echo $e->getMessage() . PHP_EOL; }
try { $record->studentId = '87654321'; } catch (Error $e) { echo $e->getMessage() . PHP_EOL; }
try { new StudentRecord('123', 'Ama'); } catch (InvalidArgumentException $e) { echo $e->getMessage() . PHP_EOL; }

