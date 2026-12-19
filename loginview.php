<?php
session_start();
require_once 'LoginController.php';

if (isset($_POST['signin'])) {
    $user = new logincontroller();
    $user->logUser($_POST['email'], $_POST['password']);
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Σύνδεση - Βιβλιοθήκη</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card auth-card p-4">
                    <h3 class="text-center mb-4 fw-bold text-primary">Σύνδεση</h3>

                    <?php if (isset($_SESSION['signup_success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['signup_success']; 
                            unset($_SESSION['signup_success']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['login_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['login_error']; 
                            unset($_SESSION['login_error']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Εισάγετε email" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Εισάγετε κωδικό" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword', this)">Εμφάνιση</button>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" name="signin" class="btn btn-primary btn-custom">Sign In</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Δεν έχετε λογαριασμό; <a href="SignupView.php">Εγγραφή εδώ</a></small><br>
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
