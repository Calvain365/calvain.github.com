<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de modification</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    $id_user = $_GET['id'];
        if(isset($_POST['send'])){
        if(isset($_POST['Nom'])&&
           isset($_POST['Email'])&&
           $_POST['Nom'] != "" &&
           $_POST['Email'] != "" 
        ){
          include_once "connect_ddb.php";
          extract($_POST);

          $sql = "UPDATE utilisateur SET Nom = '$Nom' ,  Email = '$Email' WHERE id_user = $id_user";
          if (mysqli_query($conn, $sql)){
              header("location:liste_utilisateur.php");
          }else{
              header("location:liste_utilisateur.php?message=Modification echouée");
          }
    }else {
        header("location:liste_utilisateur.php?message=Champs vides");
        }     
    }
?>
    <?php
        include_once "connect_ddb.php";

        //liste des infos de l'utilisateur
        $sql = "SELECT * FROM utilisateur WHERE id_user = $id_user";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
    ?>
    
       
    <form action="" method="post">
        <h1>Modifier un utilisateur</h1>
        <input type="text" name="Nom" value="=<?= $row['Nom'] ?>" placeholder="Nom">
        <input type="email" name="Email" value="=<?= $row['Email'] ?>" placeholder="Email">
        <input type="submit" value="Modifier" name="send">
        <input type="submit" value="Annuler" name="send">
    </form>
    <?php
    }
    ?>
    
</body>
</html>