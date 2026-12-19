<?php
require_once 'dbconnection.php';

class book extends dbconnection {
    //δείχνει τα βιβλία που ανήκουν στον χρήστη (για members)
    protected function fetchUserBooks($user_id) {
        $conn = $this->connect();
        $user_id = (int)$user_id;
        $sql = "SELECT id, title, author FROM books WHERE user_id = $user_id";
        return mysqli_query($conn, $sql);
    }
    //δείχνει τα βιβλία που ανήκουν σε όλους τους χρήστες (για librarians)
    protected function fetchAllBooks() {
        $conn = $this->connect();
        $sql = "SELECT books.id, books.title, books.author, users.username 
                FROM books 
                INNER JOIN users ON books.user_id = users.id";
        return mysqli_query($conn, $sql);
    }
}
?>
