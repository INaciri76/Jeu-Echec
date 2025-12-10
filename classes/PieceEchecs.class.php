<?php
class PieceEchecs
{

    //donées membres 
    public const BLANCHE= 1;
    public const NOIR = 2;
    private int $x;
    private int $y;
    private int $couleur;


    //constructeur
    public function __construct(int $couleur, int $x , int $y)
    {
        $this->setX($x);
        $this->setCouleur($couleur);
    }

    // ---------------------ACCESSEURS-----------------------

    //methode qui converti un objet en chain de caractere 
    public function __toString()
    {
        if ($this->couleur === 1) {
            return "Blanc" . "(x : $this->x, y : $this->y)";
        } else if ($this->couleur === 2) {
            return "Noir" . "(x : $this->x, y : $this->y)";
        }
    }

    //---------------SETTERS-------------
    public function setX(int $x): void
    {
        if ($x < 1) {
            $this->x = 1;
        } else if ($x > 8) {
            $this->x = 8;
        } else if ($x >= 1 && $x <= 8) {
            $this->x = $x; 
        } else {
            throw new  PieceEchecsException("Erreur : La valeur de X doit etre obligatoirement comprise entre 1 et 8");
        }                                                                                                                                                                                                        
                                         
    }                      

    public function setY(int $y): void
    {
        if ($y < 1) {
            $this->y = 1;
        } else if ($y > 8) {
            $this->y = 8;
        } else if ($y >= 1 && $y <= 8) {
            $this->y = $y;
        } else {
            throw new PieceEchecsException("Erreur : La valeur de Y  doit etre obligatoirement comprise entre 1 et 8" );
        }
    }

    
    public function setCouleur(int $couleur)
    { // Controle pour la couleur 
        if ($couleur === 1  ) {
            $this->couleur = $couleur;
        } else if ($couleur === 2) {
            $this->couleur = $couleur;
        }else {
            throw new PieceEchecsException ("Erreur: 1 pour blanc et 2 pour noir") ;
        }
    }

    //-----------------GETTERS-----------------
    public function getX()
    {
        return $this->x;
    }

    public function getY()
    {
        return $this->y;
    }

    public function getCouleur() 
    {
        return $this->couleur;
    }

}

