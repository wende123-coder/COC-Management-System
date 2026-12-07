<?php
include_once('connection.php');
 
class User extends connection{

    public function __construct(){

        parent::__construct();
    }
    
    public function check_login($username, $password){

        $stmt = $this->connection->prepare("SELECT * FROM users WHERE user_name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_array();
            // Verify password (supports both plain-text legacy passwords and hashed passwords)
            if($row['password'] === $password || password_verify($password, $row['password'])){
                return $row;
            }
            return false;
        }
        else{
            return false;
        }
    }
        
    public function details($sql){

        $query = $this->connection->query($sql);
        
        $row = $query->fetch_array();
            
        return $row;       
    }
    
    public function escape_string($value){
        
        return $this->connection->real_escape_string($value);
    }
}