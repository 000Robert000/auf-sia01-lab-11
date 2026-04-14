<?php
$autoloadPath = __DIR__ . '/vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die("Autoload file not found. Please run 'composer install' in the terminal.");
}

require $autoloadPath;

$host = 'localhost';
$db   = 'moviedb';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $stmt = $pdo->query("SELECT id as objectID, title, release_date, vote_average, overview, poster_url FROM moviedb");
    $movies = $stmt->fetchAll();

    $client = \Algolia\AlgoliaSearch\Api\SearchClient::create('GSMAP250W0', 'bf13e0d62d32a736f17e08d72f8bdbbd');
    
    $client->saveObjects('Movies', $movies);

    echo "Successfully pushed " . count($movies) . " records to Algolia!";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

