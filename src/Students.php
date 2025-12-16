<?php

namespace App;

class Students
{
  public string $firstName;
  public string $lastName;
  public array $grades = [];

  public function __construct(string $firstName, string $lastName)
  {
    $this->firstName = $firstName;
    $this->lastName = $lastName;
  }

  public function addGrade(int $grade): void
  {
    $this->grades[] = $grade;
  }

  public function getAverage(): float
  {
    $count = count($this->grades);
    if ($count === 0) {
      return 0;
    }

    $sum = 0;
    foreach ($this->grades as $grade) {
      $sum += $grade;
    }

    return $sum / $count;
  }
}
