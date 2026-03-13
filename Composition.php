<?php

/**
 * Exemplo de Composição:
 * A classe House (Casa) é composta por objetos Room (Cômodo).
 * Se a Casa for destruída, os Cômodos também serão, pois são criados dentro da Casa.
 */

class Room {
    private $type;

    public function __construct($type) {
        $this->type = $type;
    }

    public function getType() {
        return $this->type;
    }
}

class House {
    private $rooms = [];

    public function __construct() {
        // A composição acontece aqui: os objetos dependentes são instanciados internamente.
        $this->rooms[] = new Room("Cozinha");
        $this->rooms[] = new Room("Quarto");
        $this->rooms[] = new Room("Sala de Estar");
    }

    public function listRooms() {
        echo "Esta casa possui os seguintes cômodos:\n";
        foreach ($this->rooms as $room) {
            echo "- " . $room->getType() . "\n";
        }
    }
}

// Demonstração
$myHouse = new House();
$myHouse->listRooms();

// Ao destruir $myHouse, as instâncias de Room dentro dela deixam de ser acessíveis.
unset($myHouse);
echo "\nCasa destruída. Os cômodos não existem de forma independente.\n";

?>
