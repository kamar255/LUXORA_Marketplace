<?php

$host     = 'localhost';
$dbname   = 'marketplace_2lig';
$user     = 'root';
$password = ''; 

try {
    $options = array(
        
        PDO::ATTR_PERSISTENT         => true, 
        
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    
        1002                         => "SET NAMES utf8"
    );

    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password, $options);

} catch (PDOException $e) {

    header('Content-Type: text/html; charset=utf-8');
    die('
    <!DOCTYPE html>
    <html lang="fr">
    <head>
      <meta charset="UTF-8">
      <title>Erreur de connexion — Luxora</title>
      <style>
        body { background:#fdfaf6; font-family:sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
        .card { background:#fff; padding:40px; border:1px solid #eee; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,0.05); max-width:400px; }
        h2 { color:#d6006e; font-family:serif; }
        .details { font-size:0.7rem; color:#bbb; margin-top:20px; }
      </style>
    </head>
    <body>
      <div class="card">
        <div style="font-size:3rem">⚠️</div>
        <h2>Connexion impossible</h2>
        <p>Vérifiez vos paramètres dans <code>connexion.php</code></p>
        <div class="details">' . htmlspecialchars($e->getMessage()) . '</div>
      </div>
    </body>
    </html>');
}