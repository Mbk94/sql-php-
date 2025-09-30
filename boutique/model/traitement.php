<?php require_once "../inc/init.inc.php";


if (!empty($_POST) && isset($_POST['admin_ajout'])) { // Si le $_POST est rempli
    $reference = $_POST['reference'];
    $category = $_POST['category'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $color = $_POST['color'];
    $size = $_POST['size'];
    $public = $_POST['public'];
    $photo = $_FILES['photo']['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];


    if (!$reference || !$category || !$title || !$description || !$color || !$size || !$public || !$price || !$stock) {
        header('Location: ' . BASE_URL . 'admin/ajout_modif_produit.php?erreur=true');
    }

    // $_FILES est un tableau associatif, seulement il a des clés prédéfinies qui sont présentes même si l'image n'a pas été fournie (name,Full_path,type ,tmp_name,error,size)


    if (!$photo) {
        header('Location: ' . BASE_URL . 'admin/ajout_modif_produit.php?erreur=true');
    }


    // Si tout s'est bien passé
    if ($_FILES['photo']['error'] == 0) {
        $tmp = $_FILES['photo']['tmp_name'];



        move_uploaded_file($tmp,  '../assets/img/' . $photo);
    }
    try {

        executeRequete("INSERT INTO product (reference,category,title,description,color,size,public,photo,price,stock) VALUES (:reference,:category,:title,:description,:color,:size,:public,:photo,:price,:stock)", [
            ":reference" => $reference,
            ":category" => $category,
            ":title" => $title,
            ":description" => $description,
            ":color" => $color,
            ":size" => $size,
            ":public" => $public,
            ":photo" => $photo,
            ":price" => $price,
            ":stock" => $stock
        ]);
        header("Location:" . BASE_URL . "admin/ajout_modif_produit.php?sucess=true");
        exit;
    } catch (PDOException $error) {
        echo $error->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['inscription_submit'])) {
    $username = $_POST['username'];
    $civility = $_POST['gender'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $city = $_POST['city'];
    $address = $_POST['adresse'];
    $zip_code = $_POST['code'];

    if (!$username || !$civility || !$firstname || !$lastname || !$email || !$password || !$city || !$address || !$zip_code) {
        header('Location: ../vue/inscription.php?erreur=true');
        exit;
    }

    // Ici on fait les vérifications pour chacun
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    try {

        executeRequete("INSERT INTO users (username,password,lastname,firstname,email,gender,city,zip_code,address) VALUES (:username,:password,:lastname,:firstname,:email,:gender,:city,:zip_code,:address)", [

            ':username' => $username,

            ':password' =>  $password_hash,
            ':lastname' =>  $lastname,
            ':firstname' => $firstname,
            ':email' => $email,
            ':gender' =>  $civility,
            ':city' => $city,
            ':zip_code' => $zip_code,
            ':address' => $address
        ]);
        header('Location: ../vue/connexion.php');
        exit;
    } catch (PDOException $error) {
        echo $error->getMessage();
    };
}
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit_connexion'])) {
    $identifiant = $_POST['identifiant'];
    $password = $_POST['password'];

    // $mop = false;

    // if(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $identifiant)){
    //     $mop = true;
    // }

    $resultat = !preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $identifiant) ? executeRequete("SELECT * FROM users WHERE username = :username", [':username' => $identifiant]) : executeRequete("SELECT * FROM users WHERE email = :email", [':email' => $identifiant]);

    $user = $resultat->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['membres'] = $user;
            header('Location: ../index.php?connexion=true');
            exit;
        }
    }

    header('Location: ../vue/connexion.php?email=false');
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'deconnexion') {
    session_destroy();
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == "ajoutPanier") {
    // unset($_SESSION['panier']);
    $resultat = executeRequete("SELECT * FROM product WHERE id = :id", [':id' => $_GET['id']]);
    $produit = $resultat->fetch();
    
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    $idExiste = false;
    foreach ($_SESSION['panier'] as &$id) {
        if ($id['id'] == $produit['id']) {
            $idExiste = true;
            $id['quantite']+=1;
        }
    }

    if (!$idExiste) {
        $_SESSION['panier'][] = [
            'id' => $produit['id'],
            'nom_produit' =>  $produit['title'],
            'prix' => $produit['price'],
            'image' => $produit['photo'],
            'description' => $produit['description'],
            'quantite' => 1
        ];
    }
    $nb = 0;
    foreach ($_SESSION['panier'] as $panier) {
        $nb += $panier['quantite'];
    }

    header('Location: ' . $_SERVER['HTTP_REFERER']);
}
