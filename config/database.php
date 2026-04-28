<?php 
 
 try {
    $bd = new PDO('mysql:host=localhost;dbname=Universite;charset=utf8mb4', 'root', '');
 } catch (Exception $e) {
    die('Erreur de connexion:' . $e->getMessage());
 }
?>