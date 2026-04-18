<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de liste</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="link_container">
            <a class="link" href="ajout_user.php">Ajouter un utilisateur</a>
        </div>
    </main>
    <table>
        <thead>
            <?php 
            include_once "connect_ddb.php";
            //liste des utilisateurs
            $sql = "SELECT * FROM utilisateur";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
            //afficher les utilisateurs
            ?>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?=$row['Nom'] ?></td>
                <td><?=$row['Email'] ?></td>
                <td class="image"> <a href="modifier.php?id=<?=$row['id_user']?>"><img src="images/write.png" alt=""></a></td>
                <td class="image"><a href="supprimer.php?id=<?=$row['id_user']?>"><img src="images/remove.png" alt=""></a></td>
            </tr>
            <?php
            }
        }
        else{
            echo " <p class='message'>0 utilisateur présent !</p>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>