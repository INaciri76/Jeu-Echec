<?php
    spl_autoload_register(function($class){
        include "classes/" . $class . ".class.php";
    });

//--------DEBUGAGE-------
    const RC ="<br>";
    try {

        // $piece2 = new PieceEchecs(3, 9, 9);
        // echo $piece2;

        // $piece3 =new PieceEchecs (1, 5, 9);
        // echo $piece3;

        // -----------Test pour CAVALIER---------
            echo "Test FOU : ";
            echo RC;
            $C1 = new Cavalier (PieceEchecs::BLANCHE,5,2);
            echo $C1 . RC;
            var_dump("Test déplacement CAVALIER vers (7,2) : ", $C1->peutAllerA(7, 2));

            // var_dump("Test déplacement vers (7,3) : ", $C1->peutAllerA(7, 3));
            echo RC;
            echo RC;
            
            //---------------Test pour FOU-------------
            echo "Test FOU : ";
            echo RC;
            $F1 = new Fou (PieceEchecs::NOIR, 5,3);
            echo $F1 . RC;
            var_dump("Test deplacement FOU vers (4,2)  = TRUE : ", $F1->peutAllerA(4,2));

            echo RC;

            var_dump("Test deplacement FOU vers (5,4)  = FALSE : ", $F1->peutAllerA(5,4));

        }catch (PieceEchecsException $e) {
        echo  $e->getMessage() ."<br>";
    }
?>