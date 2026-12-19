<?php
//για τυχών errors
$messages = [];

//Δημιουργία βάσης δεδομένων
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "LibraryDB";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW DATABASES LIKE 'LibraryDB'");

if ($result->num_rows > 0) {
    //αν υπάρχει ήδη η βάση δεδομένων δεν προσπαθεί να την ξαναφτιάξει
} else {
    $sql = "CREATE DATABASE LibraryDB";
    if ($conn->query($sql) === TRUE) {
        if ("LibraryDB")
    $messages[] = "Database created successfully";
    } else {
    $messages[] = "Error creating database: " . $conn->error;
    }

    $conn->close();
    ?>


    <?php
    //Δημιουργία πινάκων για ρόλους, χρήστες, βιβλία, κρατήσεις και δανεισμούς
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "LibraryDB";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    $sql = "CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
    );";

    if ($conn->query($sql) === TRUE) {
    $messages[] = "Table roles created successfully";
    } else {
    $messages[] = "Error creating table: " . $conn->error;
    }



    $sql = "CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
    );";

    if ($conn->query($sql) === TRUE) {
    $messages[] = "Table users created successfully";
    } else {
    $messages[] = "Error creating table: " . $conn->error;
    }


    $sql = "CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(50) NOT NULL,
    author VARCHAR(50) NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
    );";

    if ($conn->query($sql) === TRUE) {
    $messages[] = "Table books created successfully";
    } else {
    $messages[] = "Error creating table: " . $conn->error;
    }

    $sql = "CREATE TABLE IF NOT EXISTS reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (book_id) REFERENCES books(id),
    user_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
    );";

    if ($conn->query($sql) === TRUE) {
    $messages[] = "Table reservations created successfully";
    } else {
    $messages[] = "Error creating table: " . $conn->error;
    }

    $sql = "CREATE TABLE IF NOT EXISTS loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (book_id) REFERENCES books(id),
    user_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
    );";

    if ($conn->query($sql) === TRUE) {
    $messages[] = "Table loans created successfully";
    } else {
    $messages[] = "Error creating table: " . $conn->error;
    }

    //Eισαγωγή δεδομένων στους πίνακες
    $sql = "INSERT INTO roles (name)
    VALUES ('librarian'),('member')";

    if ($conn->query($sql) === TRUE) {
        $messages[] = "Roles records created successfully";
    } else {
        $messages[] = "Error: " . $sql . "<br>" . $conn->error;
    }


    //hash passwords πρίν την εισαγωγή τους
    $librarianpass = "librarianpass";
    $member1pass = "member1pass";
    $member2pass = "member2pass";
    $member3pass = "member3pass";
    
    $hashedl = password_hash($librarianpass, PASSWORD_DEFAULT);
    $hashedm1 = password_hash($member1pass, PASSWORD_DEFAULT);
    $hashedm2 = password_hash($member2pass, PASSWORD_DEFAULT);
    $hashedm3 = password_hash($member3pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role_id)
    VALUES ('librarian', 'librarian@gmail.com', '$hashedl' ,'1'),
    ('member1', 'member1@gmail.com', '$hashedm1' ,'2'),
    ('member2', 'member2@gmail.com', '$hashedm2' ,'2'),
    ('member3', 'member3@gmail.com', '$hashedm3' ,'2')
    ";

    


    if ($conn->query($sql) === TRUE) {
        $messages[] = "Users records created successfully";
    } else {
        $messages[] = "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $sql = "INSERT INTO books (title, author, user_id)
    VALUES ('book1', 'author1', '2'),
    ('book2', 'author2', '3'),
    ('book3', 'author3', '4')
    ";

    if ($conn->query($sql) === TRUE) {
        $messages[] = "Books records created successfully";
    } else {
        $messages[] = "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Βιβλιοθήκη</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-start justify-content-center">

    <div class="container" >
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card auth-card p-4 text-center">
                    <h2 class="fw-bold text-primary mb-2">Βιβλιοθήκη</h2>
                    
                    <div class="d-grid gap-3">
                        <a href="LoginView.php" class="btn btn-primary btn-custom">Σύνδεση</a>
                        <a href="SignupView.php" class="btn btn-outline-success btn-custom">Εγγραφή</a>
                    </div>
                </div>

                <div class="card info-card p-4 text-center">
                    <p class="mb-0">Καλωσήρθατε στην σελίδα τις βιβλιοθήκης μας. Εδώ μπορείτε να κάνετε σύνδεση στον υπάρχων λογαριασμό σας ή να δημιουργήσετε καινούργιο. Για την δημιουργία λογαριασμού θα χρειαστείτε το κατάλληλο sign up code ανάλογα με τον ρόλο σας (Μέλος/Βιβλιοθηκάριος). Αφού συνδεθείτε στο σύστημα μπορείτε να δείτε τα βιβλία που έχεται αγοράσει!</p>
                </div>

                <div class="card map-card p-3 text-center mt-4">
                    <h5 class="fw-bold mb-3">Τοποθεσία βιβλιοθήκης στον χάρτη</h5>
                    <div id="map"></div>
                </div>

                <?php foreach ($messages as $msg): ?>
                <div class="card info-card p-4 text-center"> <?= htmlspecialchars($msg) ?></div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // αρχική θέση
        const map = L.map('map').setView([35.34182, 25.13318], 14);

        // streetmap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // marker βιβλιοθήκης
        L.marker([35.34182, 25.13318])
            .addTo(map)
            .bindPopup('<b>Βιβλιοθήκη</b>')
            .openPopup();
    </script>
    <script src="script.js"></script>

</body>



</html>
