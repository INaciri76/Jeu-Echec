<?php
    require_once "PieceEchecs.class.php";
    class Fou extends PieceEchecs {
        //pas de nouvelles données membres 
        //Pas besoin de constructeur 

        //methode qui renvoie une valeur booleene iniquant si la piece peut aller en case x et y.
        public function peutAllerA(int $posX, int $posY): bool{

            // Test nouvelle position dans echequier 
            if ($posX < 1 || $posX > 8 || $posY < 1 || $posY > 8) {
                return false;
            }

            $dx = abs($posX - $this->getX());
            $dy = abs($posY - $this->getY());

            //verification des deplacements
            if ($dx === $dy && $dx != 0)return true;
            return false;
            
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
?>