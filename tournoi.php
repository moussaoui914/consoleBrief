<?php
spl_autoload_register(function($class){
    require_once $class.'.php';
});

class Tournament {
    private $id, $title, $total_cashprice, $format;
    private $database;

    public function __construct($con){
        $this->database = $con;
    }

    public function getAll(): array
    {
        return array($this->title, $this->total_cashprice, $this->format);
    }
    
    public function setId($id){
        $this->id = $id;
    }

    public function setAll($title, $total_cashprice, $format){
        $this->title = $title;
        $this->total_cashprice = $total_cashprice;
        $this->format = $format;
    }
    
    public function selectAll(){
        $result = mysqli_query($this->database, "SELECT * FROM Tournament ORDER BY date DESC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    
    public function Create(){
        $res = mysqli_query($this->database, 
            "INSERT INTO Tournament(title, total_cashprice, format)
            VALUES('$this->title', '$this->total_cashprice', '$this->format')");
        
        if($res){
            echo "Tournoi '$this->title' inséré avec succès.\n";
        }
    }
    
    public function Delete(){
        mysqli_query($this->database, "DELETE FROM Tournament WHERE id = $this->id");
        echo "Tournoi supprimé avec succès.\n";
    }
    
    public function Update(){
        mysqli_query($this->database, 
            "UPDATE Tournament SET 
            title = '$this->title', 
            total_cashprice = '$this->total_cashprice', 
            format = '$this->format'
            WHERE id = $this->id");
        
        echo "Tournoi modifié avec succès.\n";
    }
}

while(true){
    echo "======= MENU TOURNOIS =======\n";
    echo "1. Ajouter un tournoi\n";
    echo "2. Afficher les tournois\n";
    echo "3. Modifier un tournoi\n";
    echo "4. Supprimer un tournoi\n";
    echo "5. Retour au menu principal\n";
    echo "=============================\n";

    $db = new Database("localhost","root","","sport");
    $con = $db->connect();

    $console = new Console;

    $choice = $console->input("Entrer votre choix: ");

    switch($choice){
        case '1':
            $tournament = new Tournament($con);
            $title = $console->input("Titre du tournoi: ");
            $cashprice = $console->input("Cash-prix total: ");
            $format = $console->input("Format du tournoi: ");
            
            $tournament->setAll($title, $cashprice, $format);
            $tournament->Create();
            break;
            
        case '2':
            $tournament = new Tournament($con);
            $rows = $tournament->selectAll();
            
            if(empty($rows)){
                echo "Aucun tournoi trouvé.\n";
            } else {
                foreach($rows as $row){
                    echo "ID: " . $row['id'] . "\n";
                    echo "Titre: " . $row['title'] . "\n";
                    echo "Cash-prix: " . $row['total_cashprice'] . " €\n";
                    echo "Format: " . $row['format'] . "\n";
                    echo "Date: " . $row['date'] . "\n";
                    echo "-----------------------------\n";
                }
            }
            break;
            
        case '3':
            $tournament = new Tournament($con);
        
            $id_tournament = $console->input("Entrer l'ID du tournoi à modifier: ");
            $tournament->setId($id_tournament);
            
            $title = $console->input("Entrer le nouveau titre: ");
            $cashprice = $console->input("Entrer le nouveau cash-prix: ");
            $format = $console->input("Entrer le nouveau format: ");
            
            $tournament->setAll($title, $cashprice, $format);
            $tournament->Update();
            break;
            
        case '4':
            $tournament = new Tournament($con);
            $id_tournament = $console->input("Entrer l'ID du tournoi à supprimer: ");
            $tournament->setId($id_tournament);
            $tournament->Delete();
            break;
            
        case '5':
            include "index.php";
            exit();
            break;
            
        default:
            echo "Choix invalide. Veuillez réessayer.\n";
    }
}
?>