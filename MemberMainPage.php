<?php
session_start();
//στέλνει τον χρήστη στο index.php αν δέν είναι member
if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 2) {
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
$myBooks = $bookCtrl->getUserBooks($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Member dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarUser">
                <span class="navbar-text text-white me-3 d-block d-lg-inline my-2 my-lg-0">
                    Χρήστης: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    <span class="badge bg-primary ms-1">ID: <?php echo $_SESSION['id']; ?></span>
                </span>
                <form action="" method="post" class="d-inline">
                    <button type="submit" name="signout" class="btn btn-outline-danger btn-sm">Sign Out</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card auth-card p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                <h4 class="mb-2 mb-md-0 fw-bold">Τα βιβλία που αγόρασα</h4>
                <span class="badge bg-secondary align-self-start align-self-md-center">
                    Σύνολο: <?php echo mysqli_num_rows($myBooks); ?>
                </span>
            </div>

            <?php if (mysqli_num_rows($myBooks) > 0): //δείχνει τα βιβλία του χρήστη (αν έχει) ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Τίτλος Βιβλίου</th>
                                <th>Συγγραφέας</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($myBooks)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">
                    Δεν έχετε αγοράσει κάποιο βιβλίο ακόμα.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
