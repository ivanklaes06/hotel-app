<?php
session_start();

function mostra_errors() {
    if (isset($_SESSION['error'])) {
        echo "<div class='alert alert-danger' role='alert'>{$_SESSION['error']}</div>";
        unset($_SESSION['error']);
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Cerca d'Hostes - Hotel</title>
</head>
<body>
    <?php mostra_errors(); ?>
    <main class="container mt-4">
        <h1>Cerca d'Hostes</h1>
        <p class="lead">Introdueix els criteris de cerca:</p>

        <form action="exemple.php" method="post" class="row g-3">
            <div class="col-md-6">
                <label for="firstname" class="form-label">Nom</label>
                <input type="text" class="form-control" name="firstname" id="firstname"
                       placeholder="Escriu el nom a cercar (deixar buit per a tots)">
            </div>
            <div class="col-md-6">
                <label for="lastname" class="form-label">Cognom</label>
                <input type="text" class="form-control" name="lastname" id="lastname"
                       placeholder="Escriu el cognom a cercar (deixar buit per a tots)">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">🔍 Cerca</button>
                <a href="exemple.php?firstname=&lastname=" class="btn btn-secondary">Mostrar tots</a>
            </div>
        </form>

        <div class="mt-4">
            <h3>Instruccions:</h3>
            <ul>
                <li>Deixa un camp buit per cercar tots els valors en aquell camp</li>
                <li>Utilitza <code>%</code> com a comodí (ex: <code>Mar%</code> per a noms que comencin amb "Mar")</li>
            </ul>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>