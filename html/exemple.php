<?php
require_once 'Connection.php';

function check_argument($arg_name) {
    if (!isset($_POST[$arg_name])) {
        if (!isset($_GET[$arg_name])) {
            throw new Exception("Falten paràmetres.");
        }
        $argument = trim($_GET[$arg_name]);
    } else {
        $argument = trim($_POST[$arg_name]);
    }

    if ($argument == '') {
        $argument = '%';
    }
    return $argument;
}

function get_guests_by_name($conn, $firstname, $lastname) {
    $statement = $conn->prepare("
        SELECT
            Id AS \"Id\",
            FirstName AS \"FirstName\",
            LastName AS \"LastName\"
        FROM Guests
        WHERE FirstName LIKE :firstname AND LastName LIKE :lastname
        ORDER BY LastName, FirstName
    ");
    $statement->bindParam(':firstname', $firstname);
    $statement->bindParam(':lastname', $lastname);
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function show_guests($guests) {
    if (count($guests) > 0) {
        echo "<div class='table-responsive'>";
        echo "<table class='table table-striped table-hover'>";
        echo "<thead class='table-dark'><tr><th>ID</th><th>Nom</th><th>Cognom</th></tr></thead>";
        echo "<tbody>";
        foreach ($guests as $guest) {
            echo "<tr>";
            echo "<td>{$guest['Id']}</td>";
            echo "<td>{$guest['FirstName']}</td>";
            echo "<td>{$guest['LastName']}</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
        echo "<p class='text-muted'>Total: " . count($guests) . " guest(s) trobat(s)</p>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-warning' role='alert'>";
        echo "No s'ha trobat cap hoste que compleixi els criteris de cerca.";
        echo "</div>";
    }
}

session_start();
try {
    $firstname = check_argument('firstname');
    $lastname = check_argument('lastname');
    $conn = connect();
    $guests = get_guests_by_name($conn, $firstname, $lastname);
} catch(PDOException $e) {
    $_SESSION['error'] = "Error de connexió a la base de dades: " . $e->getMessage();
    header('Location: index.php');
    exit();
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Resultats de la cerca - Hotel</title>
</head>
<body>
    <main class="container mt-4">
        <h1>Resultats de la cerca</h1>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Criteris de cerca</h5>
                <p class="card-text">
                    <strong>Nom:</strong> <?php echo htmlspecialchars($firstname === '%' ? '(qualsevol)' : $firstname); ?><br>
                    <strong>Cognom:</strong> <?php echo htmlspecialchars($lastname === '%' ? '(qualsevol)' : $lastname); ?>
                </p>
                <a href="index.php" class="btn btn-primary">← Tornar a la cerca</a>
            </div>
        </div>

        <?php show_guests($guests); ?>

        <div class="mt-4">
            <div class="alert alert-info" role="alert">
                <h4 class="alert-heading">Informació tècnica</h4>
                <p>Aquesta aplicació està executant-se en un contenidor Docker desplegat a Render.com.</p>
                <p>La connexió a la base de dades PostgreSQL es gestiona automàticament mitjançant variables d'entorn.</p>
                <hr>
                <p class="mb-0">URL actual: <code><?php echo $_SERVER['REQUEST_URI']; ?></code></p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>