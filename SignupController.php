<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'signup.php';

class signupcontroller extends Signup {

    public function createUser($username, $email, $password, $role, $signupcode) {

        //trim για να βγάλουμε τυχών κενά
        $username = trim($username);
        $email = trim($email);
        $role = trim($role);
        $signupcode = trim($signupcode);

        if ($username === '' || $email === '' || $password === '') {
            $this->fail("Συμπληρώστε όλα τα πεδία.");
        }

        if ($signupcode === '') {
            $this->fail("Εισάγετε τον κωδικό εγγραφής.");
        }

        if ($role === 'member' && $signupcode !== 'MEMB2026') {
            $this->fail("Ο κωδικός εγγραφής δεν είναι σωστός για τον ρόλο που επιλέξατε.");
        }

        if ($role === 'librarian' && $signupcode !== 'LIBR2026') {
            $this->fail("Ο κωδικός εγγραφής δεν είναι σωστός για τον ρόλο που επιλέξατε.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->fail("Το email δεν είναι έγκυρο.");
        }
        if (strlen($password) < 4) {
            $this->fail("Ο κωδικός πρέπει να αποτελείται από τουλάχιστον 4 χαρακτήρες.");
        }
        
        if ($this->userExists($username, $email)) {
            $this->fail("Το username ή το email χρησιμοποιείται ήδη.");
        }
        
        $roleid = $this->getRoleId($role);

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        if ($this->setUser($username, $email, $hashed, $roleid)) {
            unset($_SESSION['signup_old']);
            $_SESSION['signup_success'] = "Ο λογαριασμός σας δημιουργήθηκε - μπορείτε να συνδεθείτε";
            header('location: loginview.php');
            exit();
        }

        $this->fail("Κάτι πήγε στραβά κατά την εγγραφή. Δοκιμάστε ξανά.");
    }

    private function fail($message) {
        $_SESSION['signup_error'] = $message;
        header('location: SignupView.php');
        exit();
    }
}
?>
