<?php
    spl_autoload_register(function($class){
        include "classes/" . $class . ".class.php";
    });

//--------DEBUGAGE-------

    try {
        $piece = new PieceEchecs (1, 7, 2);
        echo $piece;

    }catch (PieceEchecsException $e) {
        echo  $e->getMessage() ."<br>";
    }
?>