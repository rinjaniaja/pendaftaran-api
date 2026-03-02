<?php
class Admin {

    private $conn;
    private $table_name = "admin";

    public $username;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login() {

        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE username = ? AND password = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            $this->username,
            $this->password
        ]);

        if($stmt->rowCount() > 0){
            return true;
        }

        return false;
    }
}
?>