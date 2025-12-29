<?php
spl_autoload_register(function($class){
        require_once $class.'.php';

});
class Matche {
    private $id, $scoreA, $scoreB, $equipeA, $equipeB, $tournoiID, $gagnantID;
    private $database;

    public function __construct($con){
        $this->database = $con;
    }
    //get

    public function getId(){
        return $this->id;
    }

    public function getScoreA(){
        return $this->scoreA;
    }

    public function getScoreB(){
        return $this->scoreB;
    }

    public function getEquipeA(){
        return $this->equipeA;
    }

    public function getEquipeB(){
        return $this->equipeB;
    }

    public function getTournoiID(){
        return $this->tournoiID;
    }

    public function getGagnantID(){
        return $this->gagnantID;
    }

    // set

    public function setId($id){
        $this->id = $id;
    }

    public function setScoreA($scoreA){
        $this->scoreA = $scoreA;
    }

    public function setScoreB($scoreB){
        $this->scoreB = $scoreB;
    }

    public function setEquipeA($equipeA){
        $this->equipeA = $equipeA;
    }

    public function setEquipeB($equipeB){
        $this->equipeB = $equipeB;
    }

    public function setTournoiID($tournoiID){
        $this->tournoiID = $tournoiID;
    }

    public function setGagnantID($gagnantID){
        $this->gagnantID = $gagnantID;
    }
    //crud
    
    public function getAll(){
        $result = mysqli_query($this->database, "SELECT * FROM matchs");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function Create(){
        $res = mysqli_query($this->database, "INSERT INTO matchs(score_A, score_B, equipe_A, equipe_B, tournoiID, gagnantID)
            VALUES('$this->scoreA', '$this->scoreB','$this->equipeA', '$this->equipeB', $this->tournoiID, $this->gagnantID)");
    }
    public function Delete(){
        mysqli_query($this->database, "DELETE FROM matchs WHERE id = $this->id");
    }
    
    public function Update(){
        mysqli_query($this->database, "UPDATE matchs SET score_A = $this->scoreA, score_B = $this->scoreB, equipe_A = $this->equipeA, equipe_B = $this->equipeB, tournoiID =$this->tournoiID, gagnantID =$this->gagnantID WHERE id = $this->id");
    }
    
    }

while(true){
    echo "=======MENU=======\n";
    echo "1. Ajouter un matche\n";
    echo "2. Afficher les matches\n";
    echo "3. Modifier un matche\n";
    echo "4. Supprimer un matche\n";
    echo "5. Retour au menu\n";

    $console = new Console;

    $choice = $console->input("Entrer votre choix");

    switch($choice){
        
        case '1':
            $matche = new Matche($con);
            $matche->setEquipeA($console->input("L'ID de l'equipe A du matche"));
            $matche->setEquipeB($console->input("L'ID de l'equipe B du matche"));
            
            $matche->setScoreA($console->input("Score A de matche: "));
            $matche->setScoreB($console->input("Score B de matche"));
            
            $matche->setTournoiID($console->input("L'ID de tournoi du matche"));
            $matche->setGagnantID($console->input("L'ID de l'equipe gagnate"));
            $matche->Create();
            break;
        case '2':
            $matche = new Matche($con);
            $rows = $matche->getAll();
            foreach($rows as $row){
                echo $row['id'] ."\n";
            }
            break;
        case '3':
            $matche = new Matche($con);
            $matche->setId($console->input("Entrer l'ID du matche a modifier: "));

            $matche->setEquipeA($console->input("Le nouveau ID de l'equipe A du matche"));
            $matche->setEquipeB($console->input("Le nouveau ID de l'equipe B du matche"));
            
            $matche->setScoreA($console->input("Nouveau Score A de matche: "));
            $matche->setScoreB($console->input("Nouveu Score B de matche"));
            
            $matche->setTournoiID($console->input("Nouveau ID de tournoi du matche"));
            $matche->setGagnantID($console->input("Nouveau ID de l'equipe gagnate"));
            $matche->Update();
            break;
        case '4' :
            $matche = new Matche($con);
            $matche->setId($console->input("Entrer l'ID du matche a supprimer: "));
            $matche->Delete();
    }
}
?>





















