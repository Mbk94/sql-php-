<?php 

// Exercices sur les cookies en PHP
Exercice 1 – Créer un cookie simple

But : Créer un cookie qui stocke le prénom d’un utilisateur.

HTML (index.html) : un lien vers traitement.php?prenom=Jean.

Consignes dans traitement.php :

Récupérer le prénom passé en GET.

Créer un cookie prenom qui contient ce prénom.

Rediriger vers une page resultat.html qui affiche un message de bienvenue (exemple : "Bienvenue, Jean !").

Exercice 2 – Lire un cookie

But : Vérifier si le cookie prenom existe.

HTML (index.html) : un simple lien vers traitement.php.

Consignes dans traitement.php :

Si le cookie prenom existe, rediriger vers resultat.html qui affichera "Bonjour [prenom]".

Sinon, rediriger vers une page resultat.html qui dit "Aucun prénom trouvé".

Exercice 3 – Durée de vie du cookie

But : Comprendre la notion de durée.

HTML (index.html) : un lien vers traitement.php?prenom=Alice.

Consignes dans traitement.php :

Créer un cookie prenom qui dure 1 minute seulement.

Rediriger vers resultat.html avec un message indiquant que le cookie a été créé avec une durée limitée.

Exercice 4 – Compteur de visites

But : Utiliser les cookies pour compter le nombre de visites d’un utilisateur.

HTML (index.html) : un lien vers traitement.php.

Consignes dans traitement.php :

Vérifier si un cookie visites existe.

S’il existe → l’incrémenter.

Sinon → créer le cookie avec la valeur 1.

Rediriger vers resultat.html qui affichera : "C’est votre Xème visite sur le site."

Exercice 5 – Suppression d’un cookie

But : Savoir supprimer un cookie.

HTML (index.html) : deux liens :

traitement.php?action=creer → créer un cookie prenom.

traitement.php?action=supprimer → supprimer le cookie prenom.

Consignes dans traitement.php :

Si action=creer, créer un cookie prenom avec une valeur.

Si action=supprimer, le supprimer (en lui donnant une date d’expiration passée).

Rediriger vers resultat.html qui confirme l’action ("Cookie créé" ou "Cookie supprimé").