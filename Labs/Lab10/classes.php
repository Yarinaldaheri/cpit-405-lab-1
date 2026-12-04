<?php

class Person
{
    private string $name; 

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    
    public function speak()
    {
        echo "<p>Hello, my name is " . $this->name . "</p>";
    }

    
    public function getName(): string
    {
        return $this->name;
    }
}


class Professor extends Person
{
    private float $salary; 

    public function __construct(string $name, float $salary)
    {
        parent::__construct($name);
        $this->salary = $salary;
    }

    
    public function Teach()
    {
        echo "<p>" . $this->getName() . " is teaching CPIT-405</p>";
    }
}


$person = new Person("Yarin");
$person->speak();
echo "<p>Person name: " . $person->getName() . "</p>";

$professor = new Professor("Dr. Rania", 15000.50);
$professor->speak();
$professor->Teach();
echo "<p>Professor name: " . $professor->getName() . "</p>";
?>