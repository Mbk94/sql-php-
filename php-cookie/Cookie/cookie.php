<?php
 
// $_COOKIE
 
// Un cookie est un petit fichier (4ko maximum) deposé par le serveur sur le pooste
// de l'internaute et qui peut contenir des informations. Les cookies sont automatiquement envoyée au serveur web par le navigateur
// lorsque l'internaute navigue dans les pages concernées par les cookies.
// PHP permet de récupérer trés facilement les données contenues dans un cookie :
// Elles sont donc stockées dans la superglobale $_COOKIE.
 
// Précautions à prendre avec les cookies :
// Le cookie étant sauvegardé sur le poste de l'internaute, il peut être volé ou détourné. On n'y mettre donc pas d'informations
// sensibles (mot de passe, carte bancaire ecc ..), mais des informations relatives aux préférecnces ou aux traces de vidites (produits consultés)
 
print_r($_GET);
 
// On determine la langue à afficher dans la variable $langue
if(isset($_GET['langue'])){
    $langue = $_GET['langue']; // Si l'indice (la clé) "langue" existe dans $_GET, c'est qu'on a forcement cliqué sur un lien. ON affecte donc sa valeur à la variable $langue.
} else if(isset($_COOKIE['langue'])){
    $langue = $_COOKIE['langue']; //$_COOKIE : son indice (sa clé) correspond au nom du cookie reçu. Si $_COOKIE['langue'] existe, c'est qu'on a déjà rempli et qu'on reçoit maintenant un cookie du nom de 'langue'. On affecte donc sa valeur à la variable $langue.
} else {
    $langue = 'fr'; // Par defaut, si on n'a pas cliqué sur un lien ett si le cookie 'langue' n'existe pas, on choisit 'fr'
}
 
 
// Cretion d'un cookie:
 
$un_an = 365 *24 * 60 * 60; // Exprime
 
setcookie('langue', $langue, time() + $un_an); // On envoie un cookie chez l'internaute avecun nom, une valeur, une date d'expiration exprimée en timestamp (maintenant+1an)
 
// Supprimer un cookie :
 
// Il n'existe pas de function prédéfinie pour supprimer un cookie. Dans ce cas, on le met à jour avec une date perimée (time()- 1) ou à 0, ou encore en ne mettant que que le nom du cookie dans les () de setcookie.
 
// Affichage de la langue :
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <?php
    $langueChoisie = match($langue){
        'fr' => "La langue choisie est : ",
        'en' => "The choosen language is : ",
        'it' => "La lingua scelta è : ",
        'ru' => "выбранный язык : ",
        default => "gbetbher"
    }
        ?> <h1><?php echo $langueChoisie,$langue; ?></h1>
 
    </div>
 
    <div>
        <h2>Votre langue : </h2>
        <ul>
            <li><a href="?langue=fr">Français</a></li>
            <li><a href="?langue=it">Italien</a></li>
            <li><a href="?langue=en">Anglais</a></li>
            <li><a href="?langue=ru">Russe</a></li>
        </ul>
    </div>
</body>
</html>