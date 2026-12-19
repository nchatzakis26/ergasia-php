<?php
require_once 'book.php';

class bookcontroller extends book {
    public function getUserBooks($user_id) {
        return $this->fetchUserBooks($user_id);
    }
    public function getAllBooks() {
        return $this->fetchAllBooks();
    }
}
?>
