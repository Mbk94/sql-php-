<?php


$menus = [
    "rome" => [
        "titre" => "Formule Rome",
        "image" => "./assets/img/rome.jpg",

        "prix" => "23"
    ],
    "newyork" => [
        "titre" => "Formule New-York",
        "image" => "./assets/img/nyork.jpg",

        "prix" => "25"
    ],
    "delhi" => [
        "titre" => "Formule Delhi",
        "image" => "./assets/img/delhi.jpg",

        "prix" => "24"
    ],
    "hanoi" => [
        "titre" => "Formule Hanoï",
        "image" => "./assets/img/hanoi.jpg",

        "prix" => "28"
    ]
];

$choix = isset($_GET['menu']) ? $_GET['menu'] : '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Au Pois Gourmand - Commande</title>
    <link rel="stylesheet" href="../01_Ws_Le_pois_gourmand/assets/css/style.css">
</head>

<body>
    <div class="container tr">
        <h1>Au Pois Gourmand</h1>
        <div>

            <h2 class="h22">Merci pour votre commande !</h2>
        </div>
        <div>
          


            <?php
            if ($choix != '' && isset($menus[$choix])) {

                echo "<div class=placement>";
                echo "<div class=im>";
                echo "<img src='" . $menus[$choix]['image'] . "' alt='" . $menus[$choix]['titre'] . "'>";
                echo"</div>";
                echo"<div class=txt>";
                echo "<p>Votre formule <b>" . $menus[$choix]['titre'] . "</b> arrive dans quelques instants...</p>";
                echo "<p>Nous vous souhaitons une bonne dégustation.</p>";
                echo "<p>Un café gourmand vous est proposé pour terminer votre pause gourmande en douceur.</p>";
                echo "<p class=fact>Votre facture sera de " . $menus[$choix]['prix'] . "€</p>";
                echo "<p class=bt><a href='index.php'>Choisir un autre menu</a></p>";
                echo"</div>";
                echo"</div>";
                echo"<img class=i src='./assets/img/pg.jpg'>";
            } else {
                echo "<p>Veuillez sélectionner un menu depuis la page d'accueil.</p>";
                echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
            }
            ?>
        </div>
    </div>
</body>

</html>