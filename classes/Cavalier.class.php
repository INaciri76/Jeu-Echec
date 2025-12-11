<?php
require_once "PieceEchecs.class.php";

class Cavalier extends PieceEchecs {
    // pas de nouvelles données membres
    // pas besoin de constructeur

    // méthode qui indique si le cavalier peut aller en case (x,y)
    public function peutAllerA(int $posX, int $posY): bool {
        // Vérifie que la case est dans l'échiquier
        if ($posX < 1 || $posX > 8 || $posY < 1 || $posY > 8) return false;

        $dx = abs($posX - $this->getX());
        $dy = abs($posY - $this->getY());

        // Déplacement en L : 2 cases dans une direction et 1 dans l'autre
        return ($dx == 2 && $dy == 1) || ($dx == 1 && $dy == 2);
    }
}
?>