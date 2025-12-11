<?php
require_once "PieceEchecs.class.php";
class Cavalier extends PieceEchecs {
    
    //pas de nouvelles données membres 
    //Pas besoin de constructeur 

    //methode qui renvoie une valeur booleene iniquant si la piece peut aller en case x et y.
    public function peutAllerA(int $posX, int $posY): bool {
    
        // Test nouvelle position dans echequier 
        if ($posX < 1 || $posX > 8 || $posY < 1 || $posY > 8) return false;

        $dx = abs($posX - $this->getX());
        $dy = abs($posY - $this->getY());

        //somme 3 et dist != 0
        if (($dx + $dy === 3) && $dx !=0 && $dy !=0) return true;
        else return false;  
       
    }

}

?>