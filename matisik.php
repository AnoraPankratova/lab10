
<?php

require_once (__Dir__.'/vendor/autoload.php');

use App\Students;
use App\Group;

function printStudentInfo(Students $student): void {
    echo "Имя: " . $student->firstName;
    echo "Фамилия: " . $student->lastName;
    echo "Средний балл: " . number_format($student->getAverage(), 2);
  }
  
  function printGroupInfo(Group $group): void {
    echo "Название группы: " . $group->groupName;
    echo "Количество студентов: " . count($group->students);
    echo "Общий средний балл: " . number_format($group->getGroupAverage(), 2);
  }
  
  function readStudentInfo(): ?Students {
    $firstName = readline("Введите имя студента (или оставьте пустым для выхода): ");
    if (empty($firstName)) {
      return null;
    }
    $lastName = readline("Введите фамилию студента: ");
    return new Students($firstName, $lastName);
  }
  
  function readGrades(Students $student): void {
    while (true) {
      $grade = readline("Введите оценку для " . $student->firstName . " " . $student->lastName . " (или оставьте пустым для завершения): ");
      if (empty($grade)) {
        break;
      }
      $grade = (int) $grade;
      if ($grade >= 1 && $grade <= 5) {
        $student->addGrade($grade);
      } else {
        echo "Некорректная оценка. Введите число от 1 до 5." ;
      }
    }
  }

  $groupName = readline("Введите название группы: ");
  $group = new Group($groupName);
  
  while (true) {
    $student = readStudentInfo();
    if (!$student) {
      break;
    }
    readGrades($student);
    $group->addStudent($student);
  }
  
  echo "--- Информация о студентах ---";
  foreach ($group->students as $student) {
    printStudentInfo($student);
  }

  echo "--- Информация о группе ---";
  printGroupInfo($group);
  
  $bestStudent = $group->getBestStudent();
  if ($bestStudent) {
    echo "Лучший студент: " . $bestStudent->firstName . " " . $bestStudent->lastName;
  } else {
    echo "В группе нет студентов.";
  }
