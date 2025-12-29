
CREATE TABLE Club (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    city VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE Team (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    game VARCHAR(255) NOT NULL,
    club_id INT,
    FOREIGN KEY (club_id) REFERENCES Club(id)
);


CREATE TABLE Player (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nickname VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    salary DECIMAL(10, 2) NOT NULL,
    team_id INT,
    FOREIGN KEY (team_id) REFERENCES Team(id)
);

CREATE TABLE Tournament (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    total_cashprice DECIMAL(12, 2) NOT NULL,
    format VARCHAR(100) NOT NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE `Match` (
    id INT PRIMARY KEY AUTO_INCREMENT,
    score_team1 INT NOT NULL,
    score_team2 INT NOT NULL,
    team1_id INT NOT NULL,
    team2_id INT NOT NULL,
    tournament_id INT NOT NULL,
    winner_id INT,
    FOREIGN KEY (team1_id) REFERENCES Team(id),
    FOREIGN KEY (team2_id) REFERENCES Team(id),
    FOREIGN KEY (tournament_id) REFERENCES Tournament(id),
    FOREIGN KEY (winner_id) REFERENCES Team(id)
);


CREATE TABLE Sponsor (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    financial_contribution DECIMAL(12, 2) NOT NULL,
    tournament_id INT NOT NULL,
    FOREIGN KEY (tournament_id) REFERENCES Tournament(id) ON DELETE CASCADE
);