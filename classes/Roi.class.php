<?php
class Roi extends PieceEchecs {
    public function peutAllerA(int $posX, int $posY): bool{

            // Test nouvelle position dans echequier 
            if ($this->estDanslEchequier($posX,$posY)) return false;
            

            $dx = abs($posX - $this->getX());
            $dy = abs($posY - $this->getY());

            //si une  distance sont est supereieur a 1 = faux 
            if ($dx > 1 || $dy > 1)return true;

            //si la piece reste sur sa position -> FAUX
            if($dx ===0 && $dy === 0) return false;

             return true ;
        }   

        // méthode qui indique si le cavalier peut manger une autre pièce
        public function peutManger(PieceEchecs $piece): bool {
        // 1. Pas de prise si même couleur
        if ($this->getCouleur() === $piece->getCouleur()) {
            return false;
        }

        // 2. Vérifie si le cavalier peut aller sur la case de la cible
        return $this->peutAllerA($piece->getX(), $piece->getY());
        }
}