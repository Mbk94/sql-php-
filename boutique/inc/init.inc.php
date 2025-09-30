<?php
 
// Fichier de configuration du site
 
// Connexion à la base de données
 
$pdo = new PDO(
    'mysql:host=localhost;dbname=site_commerce;charset=utf8mb4',
    'root',
    '',
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // CATCH (try catch) pourra attraper l'exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO:: FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false // POUR eviter les erreurs de typage (pour les decimal par exemple)
    )
);
 
// Session :
 
session_start();
 
// Constant qui contient le chemin du "site" :
 define('BASE_PATH', __DIR__); // Indiquer le dossier dans lequel se situe le site sans localhost. Permet de créer des chemins absolus utilisés notamment dans le header du site inclus dans différents sous-dossiers : Par conséquent les chemins relatifs vers les sources changent selon le sous-dossier, ce qui n'est pas le cas en chemin absolu.
 define('BASE_URL', '/boutique/');
 
// Inclusions internes → toujours avec __DIR__ (chemin disque)
require_once __DIR__ . '/fonctions.inc.php';