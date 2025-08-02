<?php
class Auth {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->conn, $username);
        $password = mysqli_real_escape_string($this->conn, $password);

        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = mysqli_query($this->conn, $query);

        if (!$result) {
            die("Query Error: " . mysqli_error($this->conn));
        }

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            $_SESSION["username"] = $data["username"];
            $_SESSION["role"] = $data["role"];
            return true;
        } else {
            return false;
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php");
        exit;
    }

    public function checkRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }
}
?>