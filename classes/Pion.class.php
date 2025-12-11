<?php
     require_once "PieceEchecs.class.php";

class Pion extends PieceEchecs {
 
// Pas de nouvelles donnée membres/propriétés, ni de constructeur
 
    public function peutAllerA(int $posX, int $posY): bool {
 
        if (!$this->estDanslEchequier($posX,$posY))  return false;
 
 
        if ($posX != $this->getX()) return false;
 
        switch ($this->getCouleur()) {
            case PieceEchecs::NOIR:
                $dy = $this->getY() - $posY;
                if ($this->getY() == 7 && $dy ==2) return true;
                break;
            case PieceEchecs::BLANCHE:
                $dy = $posY - $this->getY();
                if($dy == 1) return true;
                if ($this->getY() == 2 && $dy ==2) return true;
                break;
        }
        return false;
 
    }
    public function PeutManger(PieceEchecs $piece): bool{
        //verification de couleur identique 
        if ($this->getCouleur() === $piece->getCouleur())return false;

        //tester si décalage d'une case en x
        if(abs($this->getX() - $piece->getX()) != 1) return false;
        
        if($this->getCouleur() == PieceEchecs::BLANCHE && ($piece->getY() - $this->getY()) != 1) return false;
        if($this->getCouleur() == PieceEchecs::NOIR && ($this->getY() - $piece->getY()) != 1) return false;
        return true;
    }
}
 
 
