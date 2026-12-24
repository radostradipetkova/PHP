<?php
abstract class Employee {
    protected $id;
    protected $firstName;
    protected $lastName;
    protected $baseSalary;

    public function __construct($id, $firstName, $lastName, $baseSalary) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->baseSalary = $baseSalary;
    }

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getFirstName() {
        return $this->firstName;
    }

    public function setFirstName($firstName) {
        $this->firstName = $firstName;
    }

    public function getLastName() {
        return $this->lastName;
    }

    public function setLastName($lastName) {
        $this->lastName = $lastName;
    }

    public function getBaseSalary() {
        return $this->baseSalary;
    }

    public function setBaseSalary($baseSalary) {
        $this->baseSalary = $baseSalary;
    }

    abstract public function calculateSalary();

    public function getInfo() {
        return $this->id . ": " . $this->firstName . " " . $this->lastName
             . ", основна заплата: " . $this->baseSalary;
    }
}

class Developer extends Employee {
    private $overtimeHours;
    private $hourlyRate;

    public function __construct($id, $firstName, $lastName, $baseSalary, $hours, $rate) {
        parent::__construct($id, $firstName, $lastName, $baseSalary);
        $this->overtimeHours = $hours;
        $this->hourlyRate = $rate;
    }

    public function getOvertimeHours() {
        return $this->overtimeHours;
    }

    public function setOvertimeHours($hours) {
        $this->overtimeHours = $hours;
    }

    public function getHourlyRate() {
        return $this->hourlyRate;
    }

    public function setHourlyRate($rate) {
        $this->hourlyRate = $rate;
    }

    public function calculateSalary() {
        return $this->baseSalary + $this->overtimeHours * $this->hourlyRate;
    }

    public function getInfo() {
        return parent::getInfo() . ", разработчик, извънредни часове: "
             . $this->overtimeHours . ", ставка: " . $this->hourlyRate;
    }
}

class Manager extends Employee {
    private $bonusPercent;

    public function __construct($id, $firstName, $lastName, $baseSalary, $bonus) {
        parent::__construct($id, $firstName, $lastName, $baseSalary);
        $this->bonusPercent = $bonus;
    }

    public function getBonusPercent() {
        return $this->bonusPercent;
    }

    public function setBonusPercent($bonus) {
        $this->bonusPercent = $bonus;
    }

    public function calculateSalary() {
        return $this->baseSalary + $this->baseSalary * $this->bonusPercent / 100;
    }

    public function getInfo() {
        return parent::getInfo() . ", мениджър, бонус: " . $this->bonusPercent . "%";
    }
}

$employees = [
    new Developer(101, "Анна", "Иванова", 2200, 10, 25),
    new Manager(102, "Борис", "Петров", 3000, 10),
    new Developer(103, "Диана", "Георгиева", 2500, 5, 30),
    new Manager(104, "Георги", "Тодоров", 2800, 20),
    new Developer(105, "Мария", "Николова", 2100, 8, 25)
];

// Променяме стойностите и ги прочитаме обратно.
$employees[0]->setBaseSalary(2400);
$employees[0]->setOvertimeHours(12);
$employees[1]->setBonusPercent(15);

echo "Нова основна заплата: " . $employees[0]->getBaseSalary() . PHP_EOL;
echo "Извънредни часове: " . $employees[0]->getOvertimeHours() . PHP_EOL;
echo "Бонус: " . $employees[1]->getBonusPercent() . "%" . PHP_EOL;

// Едни и същи извиквания работят и за двата вида служители.
function showEmployees($employees) {
    foreach ($employees as $employee) {
        echo $employee->getInfo() . ", крайна заплата: "
             . $employee->calculateSalary() . PHP_EOL;
    }
}

echo PHP_EOL . "Преди сортиране:" . PHP_EOL;
showEmployees($employees);

// Сравняваме крайните, а не основните заплати.
usort($employees, function ($a, $b) {
    return $b->calculateSalary() <=> $a->calculateSalary();
});

echo PHP_EOL . "След сортиране по крайна заплата:" . PHP_EOL;
showEmployees($employees);

$total = 0;
foreach ($employees as $employee) {
    $total += $employee->calculateSalary();
}
echo "Обща сума: " . $total . PHP_EOL;
