<?php
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<h1>✅ Inscription réussie !</h1>";
    echo "<p>Bienvenue, votre compte est bien créé.</p>";
}

if (isset($_GET['error']) && $_GET['error']) {
    echo "<h1>Trop de caractere !</h1>";
   
}
$ville = "";
$ville = strtoupper($ville);
echo "merci pour votre soummission" , $ville;
if (isset($_GET['email']) && $_GET['email']) {
    echo "<h1>Voici mon mail !</h1>";
   echo $_GET["email"];
}

?>