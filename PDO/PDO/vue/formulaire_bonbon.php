<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Document</title>
</head>

<body>
    <h1>Ajouter un bonbon</h1>
    <?php
    if(isset($_GET['erreur']) && $_GET['erreur'] == 'true'){
        print_r($_GET);
        foreach($_GET as $key => $value){
            echo $key !== 'erreur' ? "<p style=color:red;> $value</p>" : null;
        }
    }
    ?>
    <form action="../model/traitement.php" method="post">
        <label for="nom">Nom du bonbon</label>
        <input type="text" id="nom" name="nom" required>
        <label for="saveur">Saveur du bonbon</label>
        <input type="text" id="saveur" name="saveur" required>
        <label for="couleur">Couleur du bonbon</label>
        <input type="text" id="couleur" name="couleur" required>
        <label for="prix">Prix du bonbon</label>
        <input type="number" id="prix" name="prix" min="0" required>
        <label for="stock">Bonbon en stock</label>
        <input type="number" id="stock" name="stock" min="0" required>
        <input type="submit" name="ajout_bonbon" value="Ajouter a la base de données">
    </form>
</body>

</html>