<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'login.php';

class logincontroller extends Login {
    public function logUser($email, $password) {
        $userData = $this->checkUser($email);

        if ($userData && password_verify($password, $userData['password'])) {
            $user_id = $userData['id'];
            $user_role = (int)$userData['role_id'];

            $_SESSION['id'] = $user_id;
            $_SESSION['username'] = $userData['username'];
            $_SESSION['role'] = $user_role;

            //στέλνει τον χρήστη στην κατάλληλη σελίδα ανάλογα με τον ρόλο του
            if ($user_role === 1) {
                header('location: LibrarianMainPage.php?user_id=' . $user_id);
            } else {
                header('location: MemberMainPage.php?user_id=' . $user_id);
            }
            exit();
            }

        $_SESSION['login_error'] = "Λάθος username ή password. Δοκιμάστε ξανά.";
        header('location: LoginView.php');
        exit();
    }
}
?>
