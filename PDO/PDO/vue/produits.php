<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border ="1">
        <thead>
            <th>Id</th>
            <th>Nom du bonbon</th>
            <th>Saveur du bonbon</th>
            <th>Couleur du bonbon</th>
            <th>Prix du bonbon</th>
            <th>Bonbon en stock</th>
        </thead>
        <tbody>
            <?php
            foreach($_SESSION['bonbons'] as $value){  ?>
            <tr>
                <td> <?php echo $value['id_bonbon'] ?> </td>
                <td> <?= $value['nom'] ?></td>
                <td> <?= $value['saveur'] ?></td>
                <td> <?= $value['couleur'] ?></td>
                <td> <?= $value['prix'] ?></td>
                <td> <?= $value['stock'] ?></td>
            </tr>
            <?php } ?> 
        </tbody>
    </table>
</body>
</html>