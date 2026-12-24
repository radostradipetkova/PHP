<?php
interface IName {
    public function GetName();
    public function SetName($name);
}

interface IID {
    public function SetID($id);
    public function GetID();
}

class Employer implements IName, IID {
    private $name;
    private $EGN;
    private $salary;

    public function __construct($name, $EGN, $salary) {
        $this->SetName($name);
        $this->SetID($EGN);
        $this->salary = $salary;
    }

    public function GetName() {
        return $this->name;
    }

    public function SetName($name) {
        $this->name = $name;
    }

    public function SetID($id) {
        $this->EGN = $id;
    }

    public function GetID() {
        return $this->EGN;
    }

    public function getSalary() {
        return $this->salary;
    }
}

class Clients implements IName, IID {
    private $Company_name;
    private $Bulstat;
    private $Representative;

    public function __construct($company, $bulstat, $representative) {
        $this->SetName($company);
        $this->SetID($bulstat);
        $this->Representative = $representative;
    }

    public function GetName() {
        return $this->Company_name;
    }

    public function SetName($name) {
        $this->Company_name = $name;
    }

    public function SetID($id) {
        $this->Bulstat = $id;
    }

    public function GetID() {
        return $this->Bulstat;
    }

    public function getRepresentative() {
        return $this->Representative;
    }
}

// Използваме примерни идентификатори, а не реални лични данни.
$employer = new Employer("Иван Иванов", "0000000001", 2400);
$client = new Clients("Пример ООД", "000000002", "Мария Петрова");

echo "Име: " . $employer->GetName() . PHP_EOL;
echo "ЕГН: " . $employer->GetID() . PHP_EOL;
echo "Заплата: " . $employer->getSalary() . PHP_EOL;

echo "Фирма: " . $client->GetName() . PHP_EOL;
echo "Булстат: " . $client->GetID() . PHP_EOL;
echo "Представител: " . $client->getRepresentative() . PHP_EOL;
