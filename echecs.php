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

        $C1 = new Cavalier (PieceEchecs::BLANCHE,5,2);
        echo $C1 . RC;
       var_dump("Test déplacement vers (7,2) : ", $C1->peutAllerA(7, 2));

        // var_dump("Test déplacement vers (7,3) : ", $C1->peutAllerA(7, 3));

    }catch (PieceEchecsException $e) {
        echo  $e->getMessage() ."<br>";
    }
?>