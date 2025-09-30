  <?php
    session_start();
    print_r($_POST);
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['password'])) {
        $prenom = trim($_POST['prenom']);
        $nom = trim($_POST['nom']);
        $password = trim($_POST['password']);
        $email =  trim($_POST['email']);


        echo "<br>";
    }

    if (strlen($nom) >= 2 && strlen($nom) <= 30) {
        $_SESSION['nom'] = $nom;
        echo "<p>nom valide</p>";
    } else {
        echo "<p>Nom invalide</p>";
    }
    if (strlen($prenom) >= 2 && strlen($prenom) <= 30) {
        $_SESSION['prenom'] = $prenom;

        echo "<p>prenom valide</p>";
    } else {
        echo "<p>prenom invalide</p>";
    }
    if (strlen($password) >= 6 && strlen($prenom) <= 20) {
        $_SESSION['password'] = $password;
        echo "<p>Mot de passe valide</p>";
    } else {
        echo "<p>Mot de passe  invalide</p>";
    }
    $_SESSION['email'] = $email;
    print_r($_SESSION);


    ?>


  
