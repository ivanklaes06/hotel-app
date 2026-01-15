<?php
function connect() {
    // Obtenir la URL de connexió de l'entorn
    $databaseUrl = getenv('DATABASE_URL');

    if (!$databaseUrl) {
        // Fallback per a entorn de desenvolupament local
        $databaseUrl = "postgresql://postgres:postgres@localhost:5432/hotel";
    }

    // Analitzar la URL per extreure components
    $urlParts = parse_url($databaseUrl);
    $dbName = ltrim($urlParts['path'] ?? '', '/');

    $dbconfig = [
        'server'   => $urlParts['host'] ?? 'localhost',
        'port'     => $urlParts['port'] ?? '5432',
        'db'       => $dbName ?: 'hotel',
        'username' => $urlParts['user'] ?? 'postgres',
        'password' => $urlParts['pass'] ?? '',
    ];

    $conn = new PDO(
        "pgsql:host={$dbconfig['server']};port={$dbconfig['port']};dbname={$dbconfig['db']}",
        $dbconfig['username'],
        $dbconfig['password']
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}
?>