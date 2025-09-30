<?php
/**
 * Exercice 2 — Couleurs
 * Objectif : Récupérer une couleur envoyée en GET et rediriger vers resultat.html avec la couleur.
 *
 * Étapes :
 * 1) Lire $_GET['couleur'] (valeurs attendues : rouge, vert, bleu).
 * 2) Vérifier que la couleur fait partie de la liste autorisée (sécurité/validation basique).
 * 3) Si invalide, rediriger vers index.html?error=Message
 * 4) Si valide, rediriger vers resultat.html?couleur=...
 */
$couleur = $_GET["couleur"];
if (!isset($_GET['couleur']) || empty($_GET['couleur'])) {
    header('Location: index.php?error=Message derreur');}
    if($couleur=="rouge"|| $couleur=="vert"|| $couleur=="bleu"){
         header('Location: resultat.php?couleur=' . $couleur);}
         else{
            header('Location: index.php?error=Message derreur');
         }
    