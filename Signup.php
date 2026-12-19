<?php
require_once 'DbConnection.php';

class Signup extends DbConnection {

    //ελέγχει αν υπάρχει χρήστης με το ίδιο όνομα ή email στην βάση
    protected function userExists($username, $email) {
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        $conn->close();
        return $exists;
    }

    //βρίσκει το ρόλο του χρήστη
    protected function getRoleId($role) {
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT id FROM roles WHERE name = ? LIMIT 1");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $stmt->bind_result($roleid);
        $found = $stmt->fetch();
        $stmt->close();
        $conn->close();
        return $found ? $roleid : null;
    }

    //εισαγωγή χρήστη στην βάση
    protected function setUser($username, $email, $hashed, $role_id) {
        $conn = $this->connect();
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $username, $email, $hashed, $role_id);
        $user = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $user;
    }

}
?>
