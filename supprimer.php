<?php
    $id_user = $_GET['id'];
    include_once "connect_ddb.php";
    $sql = "DELETE FROM utilisateur where id_user = $id_user";
    if (mysqli_query($conn, $sql)){
        header("location:liste_utilisateur.php?message=Suppresion réussi");

    }else {
         header("location:liste_utilisateur.php?message=Suppresion echouée");
    }
?>


