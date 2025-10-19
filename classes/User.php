<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class User {
    private $conn;

    public function __construct($db){
        $this->conn = $db->conn;
    }

    public function register($name, $email, $password){
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')";
        return $this->conn->query($sql);
    }

    public function login($email, $password){
        $result = $this->conn->query("SELECT * FROM users WHERE email='$email'");
        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                return true;
            }
        }
        return false;
    }

    public function isLoggedIn(){
        return isset($_SESSION['user_id']);
    }

    public function logout(){
        session_destroy();
    }
}
?>
