# Atividade: Composição e Agregação em PHP

Esta atividade apresenta exemplos claros de dois conceitos fundamentais da Orientação a Objetos: **Composição** e **Agregação**.

## 1. Composição

A **Composição** é uma relação "tem-um" (has-a) forte. O objeto "filho" não pode existir sem o objeto "pai". Se o pai for destruído, os filhos também serão.

### Exemplo: Casa e Cômodos
No arquivo [Composition.php](./Composition.php), temos uma classe `House` que cria objetos `Room` internamente em seu construtor.

```php
class House {
    private $rooms = [];
    public function __construct() {
        // Os cômodos são criados aqui dentro. 
        // Eles dependem do ciclo de vida da Casa.
        $this->rooms[] = new Room("Cozinha");
    }
}
```

## 2. Agregação

A **Agregação** é uma relação "tem-um" (has-a) fraca. O objeto "filho" pode existir independentemente do objeto "pai". Se o pai for destruído, os filhos continuam a existir.

### Exemplo: Departamento e Funcionários
No arquivo [Aggregation.php](./Aggregation.php), temos uma classe `Department` que recebe objetos `Employee` criados externamente.

```php
class Department {
    private $employees = [];
    public function addEmployee(Employee $employee) {
        // O funcionário é passado para o departamento.
        // Ele existe fora do escopo do departamento.
        $this->employees[] = $employee;
    }
}
```

## Como Executar

Certifique-se de ter o PHP instalado em sua máquina.

1. Para ver o exemplo de Composição:
   ```bash
   php Composition.php
   ```

2. Para ver o exemplo de Agregação:
   ```bash
   php Aggregation.php
   ```

## Referências

Para aprofundar os conhecimentos em Composição e Agregação, consulte os seguintes recursos:

- **PHP Manual: Object Aggregation/Composition**: [Documentação Oficial PHP](https://www.php.net/manual/en/language.oop5.references.php)
- **Refactoring Guru: Composite Pattern**: [Explicação Visual e Exemplos](https://refactoring.guru/design-patterns/composite)
- **Medium: Object Composition in PHP**: [Tutorial Prático](https://medium.com/@karthick.manikavasagam/object-composition-in-php-with-example-be6838bdf6a2)
- **Stack Overflow**: [Diferença entre Agregação e Composição](https://stackoverflow.com/questions/285707/what-is-the-difference-between-aggregation-composition-and-association)

---
Desenvolvido como parte da atividade de Design Patterns.
