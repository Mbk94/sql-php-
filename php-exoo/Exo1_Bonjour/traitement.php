<?php

/**
 * Exercice 1 — Bonjour
 * Objectif : Récupérer un prénom envoyé en GET et rediriger vers resultat.html en le repassant dans l'URL.

 * Étapes à réaliser :
 * 1) Récupérer la valeur envoyée dans l'URL via $_GET['prenom'] (pense à tester son existence !).
 * 2) Si le paramètre est absent ou vide, rediriger vers index.html avec un message d'erreur, par ex. index.html?error=...
 * 3) Si le paramètre est présent, rediriger vers resultat.html en ajoutant ?prenom=... (utilise rawurlencode).
 *
 * Aide :
 * - Lire un paramètre : $prenom = $_GET['prenom'] ?? '';
 * - Rediriger : header('Location: resultat.html?prenom=' . rawurlencode($prenom)); exit;
 * - En cas d'erreur : header('Location: index.html?error=' . rawurlencode('Le prénom est obligatoire.')); exit;
 
 */
$prenom = $_GET["prenom"];

if (!isset($_GET['prenom']) || empty($_GET['prenom'])) {
    header('Location: index.php?error=true');
} else {
    header('Location: resultat.php?prenom=' . $prenom);
}
