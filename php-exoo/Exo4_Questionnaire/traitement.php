<?php
/**
 * Exercice 4 — Questionnaire
 * Objectif : Lire nom et ville en GET, valider qu'ils existent/non vides, rediriger vers resultat.html avec les deux valeurs.
 *
 * Étapes :
 * 1) $nom = $_GET['nom'] ?? ''; $ville = $_GET['ville'] ?? '';
 * 2) Si vide → redirection vers index.html?error=...
 * 3) Sinon → redirection vers resultat.html?nom=...&ville=... (pense à encoder).
 */
