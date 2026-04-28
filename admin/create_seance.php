<?php
 session_start();

 if(!isset($_SESSION['email'])) {
    header("location: ../login.php");
    exit();
}
 require('../config/database.php');

// RECUPERER LES DONNEES DE L'ADMIN CONNECTE POUR AFFICHER SON PROFIL DANS LE DASHBOARD
    $array = $bd->prepare('SELECT * FROM Utilisateurs WHERE email = ?');
    $array->execute(array($_SESSION['email']));

     $admin = $array->fetch();


 if (isset($_POST['course']) && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['end_time']) && isset($_POST['qr_code']) && isset($_POST['submit'])) {
    $cours = htmlspecialchars($_POST['course']);
    $date = htmlspecialchars($_POST['date']);
    $debut = $_POST['time'];
    $fin = $_POST['end_time'];

    $stmt = $bd->prepare("INSERT INTO Seance (nom, date_seance, heure_debut, heure_fin, qr_code, create_at) 
                         VALUES (:nom, :date_seance, :heure_debut, :heure_fin, :qr_code, NOW())") or die(print_r($bd->errorInfo())
                        );    

    $stmt->bindParam(':nom', $cours);
    $stmt->bindParam(':date_seance', $date);
     $stmt->bindParam(':heure_debut', $debut);
     $stmt->bindParam(':heure_fin', $fin);
     $stmt->bindParam(':qr_code', $_POST['qr_code']);
    

    $stmt->execute();

    

   
 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/dashboard_admin.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp">
</head>

<style>
    form {
        background-color: var(--color-white);
        padding: 1.8rem;
        margin-top: 2.2rem;
        border-radius: 2rem;
        box-shadow: 0 2rem 3rem var(--color-light);
        max-width: auto;
        height: 90vh;
        max-height: 100vh;
        font-size: 1.6rem;
        font-weight: 600;
    }
    form:hover {
        box-shadow: none
    }
    form label {
        display: inline-block;
        margin-bottom: 0.5rem;
    }

    form input {
        background-color: var(--color-light);
        width: 100%;
        padding: 0.5rem;
        margin-bottom: 1rem;
        border: 1px solid var(--color-light);
        border-radius: 0.5rem;
        font-size: 1.4rem;
        font-weight: 500;
        color: var(--color-dark);
    }
    form button {
        background-color: var(--color-primary);
        color: var(--color-white);
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 0.5rem;
        font-size: 1.4rem;
        font-weight: 600;
        cursor: pointer;
    }
</style>
<body>
    <div class="container">
        <?php include('../includes/aside.php'); ?>
        
        <main>
        <h1>Créer une séance</h1>
        <form action="create_seance.php" method="POST">
            <label for="course">Cours: </label>
            <input type="text" id="course" name="course" placeholder="Entrez le nom du cours" required><br><br>

            <label for="date">Date: </label>
            <input type="date" id="date" name="date" required><br><br>

            <label for="time">Heure: </label>
            <input type="time" id="time" name="time" required><br><br>

            <label for="end_time">Heure de fin: </label>
            <input type="time" id="end_time" name="end_time" required><br><br>

            <label for="qr_code">Code QR: </label>
            <input type="text" id="qr_code" name="qr_code" placeholder="http://example.com/qr-code" required><br><br>

            <button type="submit" onclick="generateQRCode()" name="submit">Créer la séance</button>
        </form>
    </main>

    <!----------------- END OF MAIN ----------------->

        <div class="right">
            <div class="top">
                <button id="menu-btn">
                    <span class="material-icons-sharp">menu</span>
                </button>
                <div class="theme-toggler">
                    <span class="material-icons-sharp active">light_mode</span>
                    <span class="material-icons-sharp">dark_mode</span>
                </div>

                <div class="profile">
                    <div class="info">
                        <p>Hey, <b><?= $admin['username'] ?></b></p>
                        <small class="text-muted">Professeur</small>
                    </div>
                    <div class="profile-photo">
                        <img src="../assets/image/<?= $admin['profil'] ?>" alt="profile photo">
                    </div>
                </div>
            </div>

            <!----------------- END OF TOP ----------------->

            <div class="recent-updates" id="qr-result">
                <h2>QR Code généré: </h2>

                <img id="qr-image" src="" alt="QR Code généré" >
                <small>Faites un clic droit pourl'enregistrer</small>
            </div>
    </div>
    

    <script src="../assets/js/dashbord.js"></script>
    
    <!-- SCRIPT POUR GENERER LE QR CODE -->

    <script>
        function generateQRCode() {
            const qrCodeInput = document.getElementById('qr_code');
            const qrCodeValue = qrCodeInput.value;
            const qrImage = document.getElementById('qr-image');

            if (qrCodeValue === "") {
                alert("Veuilez entrer un lien ou du texte");
                return;
            }

            //URL -> API Qrickit

            const baseURL = "https://qrickit.com/api/qr.php";
            const finalURL = `${baseURL}?d=${encodeURIComponent(qrCodeValue)}&addtext=Scanner%20le%20QR%20Code&txtcolor=444444&bgdcolor=000000&qrsize=200`;

            qrImage.src = finalURL;

            // Utiliser une bibliothèque de génération de QR code (par exemple, QRCode.js)
            // pour générer le QR code à partir de la valeur saisie
            // Vous pouvez inclure la bibliothèque dans votre projet et l'utiliser ici
        }
    </script>
</body>
</html>