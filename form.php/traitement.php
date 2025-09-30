

// Utiliser form.php pour le formulaire

/** Exercice 1 : Validation de formulaire
 * 
 *  Objectif : Vérifier si tous les champs du formulaire ont été remplis et afficher un message d'erreur pour chaque champ manquant dans form.php
 * 
 *  1 . S'assurer que tous les champs sont remplis avant d'afficher les données
 * 
 */

<?php
if (!empty($_POST['email']) && !empty($_POST['password'])) {
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    if (!preg_match('/^[A-Za-z0-9._%+\-]{1,40}@[A-Za-z0-9.\-]{1,20}\.[A-Za-z]{2,6}$/', $email) || strlen($email) > 30) {
    
}
 {
        header('Location: ./resultat.php?error=email');
        echo "<p> Trop de caractere </p>";
        exit;
    }

    // Vérification mot de passe : uniquement la longueur (10 à 20 caractères, espaces autorisés)
    if (strlen($password) < 10 || strlen($password) > 20) {
        header('Location: ./form.php?erreur=password');
        exit;
    }

    // ✅ Si tout est valide
    header('Location: ./resultat.php?success=1&email=' . htmlspecialchars($email));
    exit;

} else {
    // Si email vide
    if (empty($_POST['email'])) {
        header('Location: ./form.php?erreur=email');
        exit;
    }

    // Si password vide
    if (empty($_POST['password'])) {
        header('Location: ./form.php?erreur=password');
        exit;
    }
}
?>




/** Exercice 2 : traitement et affichage sécurisé
 * 
 *  Objectif : Afficher les données du formulaire dans resultat.php de manière sécurisée pour les éviter les attaques XSS (échapper les données avec htmlspecialchars()) (possibilité de C/C le traitement de l'exercice 1)
 * 
 */


/** Exercice 3 : Afficher les données précédentes
 * 
 *  Objectif : Réafficher les données précédemment saisies dans le formulaire après la soumission
 * 
 *  1 . Pré-remplir les champs du formulaire avec les valeurs soumises précédemment 
 * 
 *  *  Cet exercice se fera donc dans la partie formulaire directement ! (Vous devrez supprimer la partie action du formulaire pour qu'il redirige la requête sur la même page)
 * 
 */

/** Exercice 4 : Limitation de longueur pour adresse 
 * 
 *  Objectif : Limiter la longueur de l'adresse saisie par l'utilisateur à 200 caractères et afficher un message d'avertissement si ce seuil est dépassé
 * 
 *  1 . Verifier la longueur du champ adresse
 * 
 *  2 . Afficher un message si la longueur dépasse 130 caractères
 * 
 * 
 * Ne pas oublier de réactiver la partie action pour qu'il redirige la requête sur cette page
 */

/** Exercice 5 : Conversion de données
 * 
 *  Objectif : Convertir la ville en majuscule avant de l'afficher et afficher un message de confirmation 
 * 
 *  1 . Convertir la ville reçue du formulaire en majuscule
 * 
 *  2 . Afficher la ville en majuscule ainsi qu'un message de confirmation 'merci pour votre soumission'
 * 
 */
