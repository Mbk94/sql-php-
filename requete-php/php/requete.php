<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les requetes </title>
</head>

<body>
    <h1>Les requetes HTTP</h1>
    <h2>Qu'est ce que HTTP</h2>
    <p>HTTP (HyperText Transfer Protocol ) est un protocole de communication qui est utilisé pour envoyer et recevoir des informations sur le web. Il fonctionnne selon un modéle client-serveur, ou le client envoie une requete et le repond avec la ressource demandée</p>
    <p><strong>Client :</strong> Généralement un navigateur web qui envoie une requete pour une ressource.</p>
    <p><strong>Serveur :</strong>Heberge les resssources demandées et repond aux requetes des clients</p>
    <hr>

    <h2>Structure de la requete HTTP</h2>
    <pre><code>GET /index.html HTTP/1.1</code></pre>
    <p><strong>Méthode PHP :</strong>Le type d'operation a effecgtuer (GET,POST,PUT,DELETE,etc..)</p>
    <p><strong>URI (Uniform Ressource Identifier) :</strong>L'adresse de la ressource demandée .</p>
    <hr>
    <h2>En-tetes de requete</h2>
    <p>Les en-tetes fournissent des informations supplementaires sur la requete.ils sont facultatifs amis souvent utilisés pour transmettre des données importantes </p>
    <p>Exemple d'en-tetes courants :</p>
    <ul>
        <li><strong>Host :</strong>Indique le nom de domaine du serveur</li>
        <li><strong>User-agent :</strong>Forunit des informations sur le client (navigateur , version).</li>
        <li><strong>Accept : </strong>Specifie les types de médias que le client peut traiter (HTML,JSON,XML,etc..)</li>
        <li><strong>Authorization :</strong>Utilisé pour transmettre des informations d'authentification.</li>
    </ul>
    <h2>Le corps de la requete </h2>
    <p>Il est utilisé principalement avec les methodes POST ET PUT pour envoyer des données au serveur (comme les données d'un formulaire ).</p>
    <p>Le corps de la requete est facultatifs et souvent vide pour les methodes comme GET.</p>
    <P>Exemple de données formulaire avec post </P>
    <pre><code>username-john&password=jgdflkgjeroitzcr</code></pre>
    <p>On peut trés bien utiliser les parametre d'URL avec POST, mais c'est tres tres déconseillé</p>

    <pre><code>
        <!---Attention cet exemple montre les mauvais pratique ne faites pas ca -->
        <form action="requete.php?id=123&type=test" method="POST">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
            <label for="prenom">Prenom :</label>
            <input type="text" id="prenom" name="prenom" required>
            <input type="submit" value="envoyer">
        </form>
    </code></pre>
    <?php
    // Les superglobales : $_GET / $_POST (types : [])
    echo '<pre>';
    print_r($_GET);
    echo '</pre>';

    $nom = $_GET['id'];
    $mdp = $_GET['type'];
    echo $nom . '' . $mdp . '';
    // Recuperation des données en POST
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    function salut($nom, $prenom)
    {
        echo "Salut et bienvenue $nom $prenom";
    }
    salut($nom, $prenom);

    // Affichage des données :
    echo "Nom (parametre url)" . htmlspecialchars($_GET["id"]) . "<br>";
    echo "Autre parametre" . htmlspecialchars($_GET["type"]) . "<br>";
    echo "Nom (Parametre POST)" . htmlspecialchars($_POST["nom"]) . "<br>";
    echo "Prenom (Parametre POST)" . htmlspecialchars($_POST["prenom"]) . "<br>";




    ?>


    <h2>Codes Statu HTTP</h2>
    <ul>
        <li><strong>200 OK :</strong>La requete a reussi et la reponse contient la ressource demandée</li>
        <li><strong>400 Bad Request :</strong>La requete est mal formée</li>
        <li><strong>401 Unauthorized</strong>Authentification nécessaire</li>
        <li><strong>403 Forbidden :</strong>Acces Refusé meme si authentifié </li>
        <li><strong>404 Not Found :</strong>La ressource demandée est introuvable.</li>
        <li><strong>500 Internam Server Error:</strong>Le serveur a recontre une erreur</li>
        <li><strong>502 Bad Gateway</strong>Le serveur a recu une reponse invalide d'un autre serveur </li>
        <li><strong>503 Service unavailable</strong>Le serveur est temporairement indisponible, surcharge ou en maintenance</li>
    </ul>

</body>

</html>