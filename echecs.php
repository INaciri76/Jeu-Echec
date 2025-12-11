<?php
spl_autoload_register(function($class){
    include "classes/" . $class . ".class.php";
});

//--------DEBUGAGE-------
const RC ="<br>";
try {
    // -----------Test pour CAVALIER---------
    echo "Test CAVALIER : " . RC;
    $C1 = new Cavalier(PieceEchecs::BLANCHE, 5, 2);
    echo $C1 . RC;
    var_dump("Test déplacement CAVALIER vers (7,2) : ", $C1->peutAllerA(7, 2));
    echo RC . RC;

    //---------------Test pour FOU-------------
    echo "Test FOU : " . RC;
    $F1 = new Fou(PieceEchecs::NOIR, 5, 3);
    echo $F1 . RC;
    var_dump("Test déplacement FOU vers (4,2) = TRUE : ", $F1->peutAllerA(4,2));
    echo RC;
    var_dump("Test déplacement FOU vers (5,4) = FALSE : ", $F1->peutAllerA(5,4));
    echo RC . RC;

    // Création de plusieurs pièces
    $fouBlanc = new Fou(PieceEchecs::BLANCHE, 4, 4);
    $cavalierNoir = new Cavalier(PieceEchecs::NOIR, 4, 3);
    $pionBlanc = new Pion(PieceEchecs::BLANCHE, 2, 2);

    // Stockage direct dans un tableau
    $pieces = [$C1, $F1, $fouBlanc, $cavalierNoir, $pionBlanc];

    // Affichage du tableau
    echo "<h2>Liste des pièces : </h2>";
    foreach ($pieces as $piece) {
      echo get_class($piece) . " " . $piece . RC;
    }

    //--------------------TEST MANGER--------------------
    echo RC . "Test MANGER : " . RC;    
    echo "Fou " . $fouBlanc . " mange Cavalier " . $cavalierNoir . " : " ; 
    echo $fouBlanc->peutManger($cavalierNoir) ? "VRAI" : "FAUX";


} catch (PieceEchecsException $e) {
    echo $e->getMessage() . RC;
}
?>