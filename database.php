<?php
class database{
    public $host;
    public $db_name;
    public $username;
    public $password;

    public function __construct($host, $user, $pass,$db){
        $this->host = $host;
        $this->db_name = $db;
        $this->username = $user;
        $this->password = $pass;
    }
    public function connect(){
        return mysqli_connect($this->host, $this->username, $this->password , $this->db_name);
    }
}

