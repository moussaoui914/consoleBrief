<?php
spl_autoload_register(function($class){
        require_once $class.'.php';
});

while(true){
    echo "======MENU=======\n";
    echo "1. Gestion des clubs\n";
    echo "2. Gestion des equipes\n";
    echo "3. Gestion des joueurs\n";
    echo "4. Gestion des matchs\n";
    echo "5. Gestion des tournois\n";
    echo "6. Gestion des sponsors\n";

    $console = new Console;

    $choice = $console->input("Entrer votre choix");

    switch($choice){
        
        case '1':
            include "club.php";
            break;
        case '2':
            include "team.php";
            break;
        case '3':
            include "player.php";
            break;
        case '4':
            include "match.php";
            break;
        case '5':
            include "tournoi.php";
            break;
        case '6':
            include "sponsor.php";
            break;
        case '7':
            include "statistiques.php";
            break;
    }
}

?>