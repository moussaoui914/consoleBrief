<?php
spl_autoload_register(function($class){
        require_once $class.'.php';

});

class Equipe {
    private $id, $name, $game, $club_id;
    private $database;

    public function __construct($con){
        $this->database = $con;
    }

       public function getAll(): array
    {
        return array($this->name, $this->game,$this->club_id);
    }

    public function setId($id){
        $this->id=$id;
    }

    public function setAll($name,$game,$club_id){
        $this->name=$name;
        $this->game = $game;
        $this->club_id = $club_id;
    }
    
    public function selectAll(){
        $result = mysqli_query($this->database, "SELECT * FROM team");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function Create(){
        $res = mysqli_query($this->database, "INSERT INTO team(name, game, club_id)  
            VALUES('$this->name', '$this->jeu', $this->clubID)");
    }
    public function Delete(){
        mysqli_query($this->database, "DELETE FROM team WHERE id = $this->id");
    }
    
    public function Update(){
        mysqli_query($this->database, "UPDATE team SET name = '$this->name', game = '$this->game', club_id = $this->club_id WHERE id = $this->id");
    }
    
}

while(true){
    echo "=======MENU=======\n";
    echo "1. Ajouter un equipe\n";
    echo "2. Afficher les equipes\n";
    echo "3. Modifier un equipe\n";
    echo "4. Supprimer un equipe\n";

    $console = new Console;

    $choice = $console->input("Entrer votre choix");

    switch($choice){
        
        case '1':
            $equipe = new Equipe($con);
            $name = $console->input("Nom de l'equipe: ");
            $game = $console->input("Jeu de l'equipe: ");
            $club_id = $console->input("ID de club de l'equipe:  ");
            $equipe->setAll($name,$name,$club_id);
            $equipe->Create();
            break;
        case '2':
            $equipe = new Equipe($con);
            $rows = $equipe->selectAll();
            foreach($rows as $row){
                echo $row['name'] ." || ".$row['name']."\n";
            }
            break;
        case '3':
            $equipe = new Equipe($con);
            $equipe->setId($console->input("ID de l'equipe a modifier: "));

            $name = $console->input("Nouveu nom de l'equipe ");
            $game = $console->input("Nouveu jeu de l'equipe ");
            $club_id = $console->input("L'ID de nouveau club de l'equipe  ");
            $equipe->setAll($name,$name,$club_id);
            $equipe->Update();
            break;
        case '4' :
            $equipe = new Equipe($con);
            $equipe->setId($console->input("Entrer l'ID de l'equipe a supprimer: "));
            $equipe->Delete();
    }
}
?>