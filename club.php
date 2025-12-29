<?php
spl_autoload_register(function($class){
        require_once $class.'.php';
});

class Club {
    private $id, $name, $city;
    private $database;

    public function __construct($con){
        $this->database = $con;
    }

       public function getAll(): array
    {
        return array($this->name, $this->city);
        
    }
    
    public function setId($id){
        $this->id=$id;
    }

    public function setAll($name,$city){
        $this->name=$name;
        $this->city = $city;
    }
    
    public function selectAll(){
        $result = mysqli_query($this->database, "SELECT * FROM club");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function Create(){
        $res = mysqli_query($this->database, "INSERT INTO club(name, city)
            VALUES('$this->name', '$this->city')");
        if($res){
            echo "Club $this->name inserer avec succes .\n";
        }
    }
    public function Delete(){
        mysqli_query($this->database, "DELETE FROM club WHERE id = $this->id");
    }
    
    public function Update(){
        mysqli_query($this->database, "UPDATE club SET name = '$this->name', city = '$this->city' WHERE id = $this->id");
    }
    
    }

while(true){
    echo "=======MENU=======\n";
    echo "1. Ajouter un club\n";
    echo "2. Afficher les club\n";
    echo "3. Modifier un club\n";
    echo "4. Supprimer un club\n";
    echo "5. Retour au menu\n";



    $db = new Database("localhost","root","","sport");
    $con = $db->connect();

    $console = new Console;

    $choice = $console->input("Entrer votre choix");

    switch($choice){
        
        case '1':
            $club = new Club($con);
            $club_name = $console->input("Nom de club: ");
            $club_city = $console->input("Nom de ville de club");
            $club->setAll($club_name,$club_city);
            $club->Create();
            break;
        case '2':
            $club = new Club($con);
            $rows = $club->selectAll();
            foreach($rows as $row){
                echo $row['name'] ." à ".$row['city'] ."\n";
            }
            break;
        case '3':
            $club = new Club($con);
            $id_club = $console->input("Entrer l'ID du club a modifier: ");
            $club->setId($id_club);
            $club_name = $console->input("Entrer le nouveau nom: ");
            $club_city = $console->input("Entrer la nom de la nouvelle ville: ");
            $club->setAll($club_name,$club_city);
            $club->Update();
            break;
        case '4' :
            $club = new Club($con);
            $club->setId($console->input("Entrer l'ID du club a supprimer: "));
            $club->Delete();
        case '5' :
            include "index.php";
    }
}
?>