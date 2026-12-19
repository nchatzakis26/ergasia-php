<?php
require_once 'dbconnection.php';

class login extends dbconnection {
    //βρίσκουμε το email του χρήστη
    protected function checkUser($email) {
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $user;
    }
}
?>
