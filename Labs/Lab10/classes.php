<?php
// Student ID: 2307260
// Name: Yarin Aldaheri
// CPIT-405 Lab 10 - Task 2: Translate the class diagram (Person and Professor)

class Person
{
    private string $name; // - name: String

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    // + speak()
    public function speak()
    {
        echo "<p>Hello, my name is " . $this->name . "</p>";
    }

    // + getName(): String
    public function getName(): string
    {
        return $this->name;
    }
}

// Professor inherits from Person (the arrow in the diagram)
class Professor extends Person
{
    private float $salary; // - salary: Float

    public function __construct(string $name, float $salary)
    {
        parent::__construct($name);
        $this->salary = $salary;
    }

    // + Teach()
    public function Teach()
    {
        echo "<p>" . $this->getName() . " is teaching CPIT-405</p>";
    }
}

// Demo code
$person = new Person("Yarin");
$person->speak();
echo "<p>Person name: " . $person->getName() . "</p>";

$professor = new Professor("Dr. Rania", 15000.50);
$professor->speak();
$professor->Teach();
echo "<p>Professor name: " . $professor->getName() . "</p>";
?>