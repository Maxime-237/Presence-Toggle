<?php 
session_start();
require('config/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
       $email = trim($_POST['email']);
       $password = $_POST['password'];
       
       $req = $bd->prepare('SELECT * FROM Utilisateurs WHERE email = ?');
       $req->execute(array($email));
       $user = $req->fetch();

       if ($user) {           
           if (password_verify($password, $user['password'])) {
               $_SESSION['user_id'] = $user['id'];
               $_SESSION['email'] = $user['email'];
               $_SESSION['username'] = $user['username'];
               $_SESSION['profil'] = $user['profil'];
               $_SESSION['grade'] = $user['grade'];

               if ($user['grade'] === 'Etudiant') {
                    // echo '<script>alert("Bienvenu chers etudiant !")</script>';
                  header('location: ./etudiant/dashboard.php');
                  exit();
        
                }else if ($user['grade'] === 'Professeur') {
                    // echo '<script>alert("Bienvenu chers Professeur !")</script>';
                  header('location: ./admin/dashboard.php');
                  exit();
               }                

           } else {
               echo '<script>alert("Mot de passe incorrect")</script>';
           }
       } else {
           echo '<script>alert("Email incorrect");</script>';
       }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONNECTEZ-VOUS ICI</title>
    <link rel="stylesheet" href="./assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="welcome-text">
            <h2>WELCOME BACK!</h2>
            <P>Already a member ? Please login</P>
        </div>
        <form action="login.php" method="post" class="login-box">
            
          
                <h2>Login</h2>
                <div class="input-box">
                    <i class="fa-solid fa-user icon"></i>
                    <input type="email" placeholder="Email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" placeholder="Password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" class="login-button">Login</button>
                <div class="register-link">
                    <p>Don't have on account?
                        <a href="register.php">Sign up</a>
                    </p>
                    
                </div>
                
            
        </form>
        
    </div>
    
</body>
</html>