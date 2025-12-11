<?php
    abstract class PieceEchecs
{

    //donées membres 
    public const BLANCHE= 1;
    public const NOIR = 2;
    protected int $x;
    protected int $y;
    private int $couleur;


    //constructeur
    public function __construct(int $couleur, int $x , int $y)
    {
        $this->setCouleur($couleur);
        $this->setX($x);
        $this->setY($y);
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
             throw new  PieceEchecsException("Erreur : La valeur de X doit etre obligatoirement comprise entre 1 et 8");
        } else if ($x > 8) {
             throw new  PieceEchecsException("Erreur : La valeur de X doit etre obligatoirement comprise entre 1 et 8");
        } else  {
            $this->x = $x; 
        }                                                                                                                                                                                                    
                                         
    }                      

    public function setY(int $y): void
    {
        if ($y < 1) {
            throw new PieceEchecsException("Erreur : La valeur de Y  doit etre obligatoirement comprise entre 1 et 8" );
        } else if ($y > 8) {
            throw new PieceEchecsException("Erreur : La valeur de Y  doit etre obligatoirement comprise entre 1 et 8" );
        } else {
            $this->y = $y;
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

    protected function estDanslEchequier(int $posX, int $posY) : bool{
         if ($posX < 1 || $posX > 8 || $posY < 1 || $posY > 8) return false;
         return true;
    }

    public abstract function peutAllerA(int $posX, int $posY): bool;

    public abstract  function PeutManger(PieceEchecs $piece) : bool;

}