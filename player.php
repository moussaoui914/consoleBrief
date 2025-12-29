<?php
spl_autoload_register(function($class){
        require_once $class.'.php';

});
class Player implements Participant{
    private $id, $nickname, $role, $salary, $team_id;
    private $database;

    public function __construct($con){
        $this->database = $con;
    }

       public function getAll(): array
    {
        return array($this->nickname, $this->role,$this->salary,$this->team_id);
    }

    public function setId($id){
        $this->id=$id;
    }

    public function setAll($nickname,$role,$salary,$team_id){
        $this->nickname=$nickname;
        $this->role = $role;
        $this->salary = $salary;
        $this->team_id = $team_id;
    }
    
    public function selectAll(){
        $result = mysqli_query($this->database, "SELECT * FROM player");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function create(){
        $res = mysqli_query($this->database, "INSERT INTO player(nickname, role, salary, team_id)
            VALUES('$this->nickname', '$this->role', $this->salary, $this->team_id)");
        if($res){
            echo "Player $this->nickname inserted succesfully .\n";
        }else {
            echo "Failed";
        }
    }
    public function delete(){
        mysqli_query($this->database, "DELETE FROM player WHERE id = $this->id");
    }
    
    public function update(){
        mysqli_query($this->database, "UPDATE player SET nickname = '$this->nickname', role = '$this->role', salary = $this->salary, team_id =$this->team_id WHERE id = $this->id");
    }
    
    }

while(true){
    echo "=======MENU=======\n";
    echo "1. Ajouter un joueur\n";
    echo "2. Afficher les joueur\n";
    echo "3. Modifier un joueur\n";
    echo "4. Supprimer un joueur\n";
    echo "5. Retour au menu\n";


    $db = new Database("localhost","root","","sport");
    $con = $db->connect();

    $console = new Console;

    $choice = $console->input("Entrer votre choix");

    switch($choice){
        
        case '1':
            $joueur = new Player($con);
            $nickname = $console->input("Nom de joueur: ");
            $role = $console->input("Role de joueur");
            $salary = $console->input("Salaire de joueur");
            $team_id = $console->input("L'ID de l'equipe du joueur");
            $joueur->setAll($nickname,$role,$salary,$team_id);
            $joueur->Create();
            break;
        case '2':
            $joueur = new Player($con);
            $rows = $joueur->selectAll();
            foreach($rows as $row){
                echo $row['nickname'] ."||".$row['role'] ."||" .$row['salary'] ."\n";
            }
            break;
        case '3':
            $joueur = new Player($con);
            $id_player = $console->input("Entrer l'ID du Joueur a modifier: ");
            $nickname = $console->input("Entrer le nouveau Nom: ");
            $role = $console->input("Entrer le nouveau role du joueur: ");
            $salary = $console->input("Entrer le nouveau salaire du joueur: ");
            $team_id = $console->input("L'ID de l'equipe du joueur");
            $joueur->setId($id_player);
            $joueur->setAll($nickname,$role,$salary,$team_id);
            $joueur->Update();
            break;
        case '4' :
            $joueur = new Joueur($con);
            $joueur->setId($console->input("Entrer l'ID du joueur a supprimer: "));
            $joueur->Delete();
    }
}
?>














