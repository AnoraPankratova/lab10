<?php

namespace App;

class Group
{
  public string $groupName;
  public array $students = [];

  public function __construct(string $groupName)
  {
    $this->groupName = $groupName;
  }

  public function addStudent(Students $student): void
  {
    $this->students[] = $student;
  }

  public function getGroupAverage(): float
  {
    if (empty($this->students)) {
      return 0;
    }
    $total = 0;
    foreach ($this->students as $student) {
      $total += $student->getAverage();
    }
    return $total / count($this->students);
  }

  public function getBestStudent(): ?Students
  {
    if (empty($this->students)) {
      return null;
    }
    $bestStudent = null;
    $bestAverage = -1;
    foreach ($this->students as $student) {
      $average = $student->getAverage();
      if ($average > $bestAverage) {
        $bestAverage = $average;
        $bestStudent = $student;
      }
    }
    return $bestStudent;
  }
}
