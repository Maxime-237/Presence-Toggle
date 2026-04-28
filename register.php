<?php
session_start();

if (!empty($_POST["username"]) && !empty($_POST["email"]) && !empty($_POST["grade"]) && !empty($_POST["password"])) {

    require 'config/database.php';

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $grade = $_POST['grade'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $profil = $_FILES['profil']['name'];
    if($_FILES['profil']['error'] == 0) {
        if($_FILES['profil']['size'] <= 3000000) {
             $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
             $file_extension = strtolower(pathinfo($profil, PATHINFO_EXTENSION));
             if(in_array($file_extension, $allowed_extensions)) {
                 move_uploaded_file($_FILES['profil']['tmp_name'], 'assets/image/'.basename($profil)) ;
             } else {
                 echo '<script> alert("Format de fichier non autorisé. Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés.") </script>';
             }
        } else {
            echo '<script> alert("Le fichier est trop volumineux.") </script>';
        }
    } else {
        echo '<script> alert("Erreur lors du téléchargement de l\'image de profil") </script>';
    }

    //test si email existe deja
    $rq = $bd->prepare('SELECT count(*) as numberEmail FROM Utilisateurs WHERE email = ?');
    $rq->execute(array($email));
    while ($email_verification = $rq->fetch()) {
        if ($email_verification['numberEmail'] != 0) {
            header('location: register.php?error=1');
            exit();
        }
    }   

    $sql = "INSERT INTO Utilisateurs (username, email, grade, password, profil) VALUES (:username, :email, :grade, :password, :profil)";
    $stmt = $bd->prepare($sql);

    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':grade', $grade);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':profil', $profil);

    $stmt->execute();

    $user = $stmt->fetch();
    
    $_SESSION['email'] = $email;
    $_SESSION['grade'] = $grade;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $username;
    $_SESSION['profil'] = $profil;

    

    if ($grade === 'Etudiant') {
        header('location: ./etudiant/dashboard.php?sucess=1');
        exit();
        
    }else if ($grade === 'Professeur') {
        header('location: ./admin/dashboard.php?sucess=1');
        exit();

    } 
}

       

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="./assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="welcome-text">
            <h2>Inscripion</h2>
            <P>Veuillez entrer vos informations</P>
        </div>
        <form action="register.php" method="post" class="login-box" enctype="multipart/form-data">
            
          
                <h2>Inscription</h2>
                <div class="input-box">
                    <i class="fa-solid fa-user icon"></i>
                    <input type="text" placeholder="Username" name="username"required>
                    <label>Username</label>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-envelope icon"></i>
                    <input type="text" placeholder="Email" name="email" required>
                    <label>Email</label>
                </div>

                
                <div class="input-box">
                    <i class="fa-solid fa-user-graduate icon"></i>
                    <select name="grade" placeholder="Grade" required>
                        
                        <option value="Etudiant" name="grade">Etudiant</option>
                        <option value="Professeur" name="grade">Professeur</option>
                    </select>
                    
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" placeholder="Password" name="password"required>
                    <label>Password</label>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-image icon"></i>
                    <input type="file" accept="image/*" placeholder="Ajouter une photo de profil" name="profil"required>
                    <label>Profil</label>

                </div>
                <button type="submit" class="login-button">S'inscrire</button>
                <div class="register-link">
                    <p> Vous avez déjà un compte?
                        <a href="login.php">Connectez-Vous</a>
                    </p>
                    
                </div>
                
            
        </form>
               
        
    </div>

    <?php
     if (isset(($_GET['error'])) && $_GET['error'] == 1) {
        echo '<script> alert("⚠️ Cette adresse email est deja prise") </script>';
     } 
        elseif (isset(($_GET['success']))) {
            echo '<script> alert("✅ Inscription prise correctement en compte") </script>';
        } 
    ?>
</body>
</html>