<?php

/**
 * Exemplo de Agregação:
 * A classe Department (Departamento) agrega objetos Employee (Funcionário).
 * O Funcionário pode existir sem o Departamento.
 */

class Employee {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }
}

class Department {
    private $name;
    private $employees = [];

    public function __construct($name) {
        $this->name = $name;
    }

    // Na agregação, os objetos dependentes são passados como argumentos (injeção de dependência).
    public function addEmployee(Employee $employee) {
        $this->employees[] = $employee;
    }

    public function listEmployees() {
        echo "Funcionários do departamento {$this->name}:\n";
        foreach ($this->employees as $employee) {
            echo "- " . $employee->getName() . "\n";
        }
    }
}

// Demonstração
$employee1 = new Employee("Alice");
$employee2 = new Employee("Bob");

$techDept = new Department("Tecnologia");
$techDept->addEmployee($employee1);
$techDept->addEmployee($employee2);

$techDept->listEmployees();

// Ao destruir $techDept, os objetos $employee1 e $employee2 continuam existindo.
unset($techDept);
echo "\nDepartamento destruído. No entanto, o funcionário continua existindo: " . $employee1->getName() . "\n";

?>
