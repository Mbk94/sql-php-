<?php
/**
 * Exercice 5 — Choix d'un produit
 * Objectif : Récupérer 'produit' et 'prix' via GET, valider (prix numérique), puis rediriger vers resultat.html avec les infos.
 *
 * Étapes :
 * 1) $produit = $_GET['produit'] ?? ''; $prix = $_GET['prix'] ?? null;
 * 2) Vérifier non vide pour produit et is_numeric pour prix.
 * 3) En cas d'erreur : index.html?error=...
 * 4) Sinon : resultat.html?produit=...&prix=... (encoder les valeurs)
 */
