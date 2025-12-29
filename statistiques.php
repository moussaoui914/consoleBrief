<?php
spl_autoload_register(function($class){
    require_once $class.'.php';
});

class Statistics {
    private $database;

    public function __construct($con){
        $this->database = $con;
    }

    public function ClubAndTeam($minTeams){
        $result = mysqli_query($this->database,
            "SELECT c.name as club_name, 
                    c.city,
                    COUNT(t.id) as team_count
             FROM Club c
             LEFT JOIN Team t ON c.id = t.club_id
             GROUP BY c.id
             HAVING COUNT(t.id) >= $minTeams
             ORDER BY team_count DESC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getTeamsWithHighSalary($minAverage = 5000){
        $result = mysqli_query($this->database,
            "SELECT t.name as team_name,
                    t.game,
                    c.name as club_name,
                    COUNT(p.id) as player_count,
                    SUM(p.salary) as total_salary,
                    AVG(p.salary) as avg_salary
             FROM Team t
             LEFT JOIN Player p ON t.id = p.team_id
             LEFT JOIN Club c ON t.club_id = c.id
             GROUP BY t.id
             HAVING AVG(p.salary) > $minAverage
             ORDER BY avg_salary DESC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // 3. Tournois avec un certain nombre de matchs et de sponsors (multiple HAVING)
    public function getPopularTournaments($minMatches = 3, $minSponsors = 2){
        $result = mysqli_query($this->database,
            "SELECT t.title,
                    t.total_cashprice,
                    COUNT(DISTINCT m.id) as match_count,
                    COUNT(DISTINCT s.id) as sponsor_count,
                    SUM(s.financial_contribution) as total_sponsorship
             FROM Tournament t
             LEFT JOIN `Match` m ON t.id = m.tournament_id
             LEFT JOIN Sponsor s ON t.id = s.tournament_id
             GROUP BY t.id
             HAVING COUNT(DISTINCT m.id) >= $minMatches 
                    AND COUNT(DISTINCT s.id) >= $minSponsors
             ORDER BY total_sponsorship DESC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // 4. Villes avec clubs gagnants (jointures complexes + HAVING)
    public function getWinningCities($minWins = 1){
        $result = mysqli_query($this->database,
            "SELECT c.city,
                    COUNT(DISTINCT cl.id) as club_count,
                    COUNT(DISTINCT t.id) as team_count,
                    SUM(CASE WHEN m.winner_id IS NOT NULL THEN 1 ELSE 0 END) as total_wins,
                    GROUP_CONCAT(DISTINCT cl.name SEPARATOR ', ') as clubs_in_city
             FROM Club cl
             LEFT JOIN Team t ON cl.id = t.club_id
             LEFT JOIN `Match` m ON (t.id = m.team1_id OR t.id = m.team2_id) 
                    AND t.id = m.winner_id
             GROUP BY c.city
             HAVING SUM(CASE WHEN m.winner_id IS NOT NULL THEN 1 ELSE 0 END) >= $minWins
             ORDER BY total_wins DESC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}

while(true){
    echo "======= STATISTIQUES AVANCÉES =======\n";
    echo "1. Clubs avec plusieurs équipes\n";
    echo "2. Équipes avec salaire élevé \n";
    echo "3. Tournois populaires \n";
    echo "4. Villes avec clubs gagnants \n";
    echo "5. Retour au menu principal\n";
    echo "=====================================\n";

    $db = new Database("localhost","root","","sport");
    $con = $db->connect();

    $console = new Console;
    $stats = new Statistics($con);

    $choice = $console->input("Entrer votre choix: ");

    switch($choice){
        case '1':
            echo "--- Clubs avec plusieurs équipes ---\n";
            $minTeams = $console->input("Nombre minimum d'équipes : ");
            
            $data = $stats->ClubAndTeam($minTeams);

                foreach($data as $row){
                    echo "Club: " . $row['club_name'] . "\n";
                    echo "Ville: " . $row['city'] . "\n";
                    echo "Nombre d'équipes: " . $row['team_count'] . "\n";
                    echo "-----------------------------\n";
                }

            break;
            
        case '2':
            echo "--- Équipes avec salaire élevé ---\n";
            $minAvg = $console->input("Salaire moyen minimum (défaut: 5000): ");
            $minAvg = $minAvg ?: 5000;
            
            $data = $stats->getTeamsWithHighSalary($minAvg);
            
            if(empty($data)){
                echo "Aucune équipe n'a un salaire moyen supérieur à $minAvg.\n";
            } else {
                foreach($data as $row){
                    echo "Équipe: " . $row['team_name'] . "\n";
                    echo "Jeu: " . $row['game'] . "\n";
                    echo "Club: " . $row['club_name'] . "\n";
                    echo "Nombre de joueurs: " . $row['player_count'] . "\n";
                    echo "Salaire total: " . number_format($row['total_salary'], 2) . " €\n";
                    echo "Salaire moyen: " . number_format($row['avg_salary'], 2) . " €\n";
                    echo "-----------------------------\n";
                }
            }
            break;
            
        case '3':
            echo "--- Tournois populaires ---\n";
            $minMatches = $console->input("Nombre minimum de matchs (défaut: 3): ");
            $minMatches = $minMatches ?: 3;
            
            $minSponsors = $console->input("Nombre minimum de sponsors (défaut: 2): ");
            $minSponsors = $minSponsors ?: 2;
            
            $data = $stats->getPopularTournaments($minMatches, $minSponsors);
            
            if(empty($data)){
                echo "Aucun tournoi avec $minMatches matchs et $minSponsors sponsors.\n";
            } else {
                foreach($data as $row){
                    echo "Tournoi: " . $row['title'] . "\n";
                    echo "Cash-prix: " . number_format($row['total_cashprice'], 2) . " €\n";
                    echo "Nombre de matchs: " . $row['match_count'] . "\n";
                    echo "Nombre de sponsors: " . $row['sponsor_count'] . "\n";
                    echo "Total sponsorship: " . number_format($row['total_sponsorship'], 2) . " €\n";
                    echo "-----------------------------\n";
                }
            }
            break;
            
        case '4':
            echo "--- Villes avec clubs gagnants ---\n";
            $minWins = $console->input("Nombre minimum de victoires (défaut: 1): ");
            $minWins = $minWins ?: 1;
            
            $data = $stats->getWinningCities($minWins);
            
            if(empty($data)){
                echo "Aucune ville n'a de clubs avec $minWins victoire(s) ou plus.\n";
            } else {
                foreach($data as $row){
                    echo "Ville: " . $row['city'] . "\n";
                    echo "Nombre de clubs: " . $row['club_count'] . "\n";
                    echo "Nombre d'équipes: " . $row['team_count'] . "\n";
                    echo "Victoires totales: " . $row['total_wins'] . "\n";
                    echo "Clubs dans la ville: " . $row['clubs_in_city'] . "\n";
                    echo "-----------------------------\n";
                }
            }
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