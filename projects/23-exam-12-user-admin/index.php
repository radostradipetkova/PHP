<?php

class User
{
    private $username;
    private $email;
    private $password;

    public function __construct($username, $email, $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->setPassword($password);
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setPassword($password)
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function GetInfo()
    {
        $mask = $this->password ? "********" : "не е зададена";
        return "Име: " . $this->username . ", имейл: " . $this->email
             . ", парола: " . $mask;
    }
}

class Admin extends User
{
    private $permissions = [];

    public function Set(array $permissions)
    {
        $this->permissions = $permissions;
    }

    public function getPermissions()
    {
        return $this->permissions;
    }
}

// Използване на класовете
$user = new User("Ани", "ani@example.com", "demo1");
$user->setUsername("Ана");
$user->setEmail("ana@example.com");
$user->setPassword("demo2");
echo $user->GetInfo() . PHP_EOL;

$admin = new Admin("Иван", "ivan@example.com", "demo");
$admin->Set(["четене", "редактиране"]);

echo $admin->GetInfo() . PHP_EOL;
echo "Права: " . implode(", ", $admin->getPermissions()) . PHP_EOL;
