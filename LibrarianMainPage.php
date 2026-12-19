<?php
session_start();
//στέλνει τον χρήστη στο index.php αν δεν είναι librarian
if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('location: index.php');
    exit();
}

if (isset($_POST['signout'])) {
    session_destroy();
    header('location: index.php');
    exit();
}

require_once 'bookcontroller.php';
$bookCtrl = new bookcontroller();
$allBooks = $bookCtrl->getAllBooks();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Librarian Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Librarian dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarAdmin">
                <span class="navbar-text text-white me-3 d-block d-lg-inline my-2 my-lg-0">
                    Βιβλιοθηκάριος: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    
                </span>
                <form action="" method="post" class="d-inline">
                    <button type="submit" name="signout" class="btn btn-light btn-sm fw-semibold">Sign Out</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card auth-card p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                <h4 class="mb-2 mb-md-0 fw-bold">Όλα τα αγορασμένα βιβλία των χρηστών</h4>
                <span class="badge bg-primary align-self-start align-self-md-center">
                    Σύνολο Πωλήσεων: <?php echo mysqli_num_rows($allBooks); ?>
                </span>
            </div>
            
            <?php if (mysqli_num_rows($allBooks) > 0): //εμφάνιση όλων των βιβλίων (αν υπάρχουν)?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID Αγοράς</th>
                                <th>Τίτλος Βιβλίου</th>
                                <th>Συγγραφέας</th>
                                <th>Username Αγοραστή</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($allBooks)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['username']); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">
                    Δεν υπάρχουν καταχωρημένες αγορές βιβλίων στη βάση δεδομένων.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
