<?php
session_start();
require_once 'SignupController.php';

if (isset($_POST['signup'])) {
    $newUser = new SignupController();
    $newUser->createUser(
        //βάζουμε κενό αν δεν έχει τιμή η μεταβλητή
        $_POST['username'] ?? '',
        $_POST['email'] ?? '',
        $_POST['password'] ?? '',
        $_POST['role_id'] ?? '',
        $_POST['signupcode'] ?? ''
    );
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Εγγραφή - Βιβλιοθήκη</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center py-4">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card auth-card p-4">
                    <h3 class="text-center mb-4 fw-bold text-success">Δημιουργία Λογαριασμού</h3>

                    <?php if (isset($_SESSION['signup_error'])): ?>

                    <div class="alert alert-danger">

                        <?php
                            echo htmlspecialchars($_SESSION['signup_error']);
                            unset($_SESSION['signup_error']);
                        ?>

                    <?php endif ?>

                    <form method="post" action="" onsubmit="return validateSignup()">  
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" id="username" placeholder="Επιλέξτε username" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" name="email" class="form-control" id="email" placeholder="Το email σας" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label for="signupPassword" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="signupPassword" name="password" placeholder="Τουλάχιστον 4 χαρακτήρες" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('signupPassword', this)">Εμφάνιση</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="role_id" class="form-label">Role</label>
                            <input type="radio" name="role_id" value="member" required >Member
                            <input type="radio" name="role_id" value="librarian" required >Librarian
                        </div>

                        <div class="mb-3">
                            <label for="signupcode" class="form-label">Signup code</label>
                            <input type="text" name="signupcode" class="form-control" id="signupcode" placeholder="Κωδικός εγγραφής" autocomplete="off" required>
                        </div>
                    
                        <div class="d-grid mt-4">
                            <button type="submit" name="signup" class="btn btn-success btn-custom">Εγγραφή</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Έχετε ήδη λογαριασμό; <a href="LoginView.php">Σύνδεση</a></small><br>
                        <small><a href="index.php" class="text-secondary">Επιστροφή στην αρχική</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
