<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    $error = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $Nom = $_POST['Nom'];
        $Email = $_POST['Email'];
        
        if (empty($Nom) || empty($Email)) {
            $error = "Tous les champs sont obligatoires.";
        } else {
                include_once "connect_ddb.php";
            $sql = "INSERT INTO utilisateur (Nom, Email) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $Nom, $Email);

            if ($stmt->execute()) {
                 header("location:liste_utilisateur.php");
            } else {
                 header("location:ajout_user.php?message=Ajout echoué");
            }

            $stmt->close();
            $conn->close();
        }
    }
    ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <h2>Ajouter un utilisateur</h2>
        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
        <input type="text" name="Nom" placeholder="Nom">
        <input type="email" name="Email" placeholder="Email">
        <input type="submit" value="Ajouter">
        <a class="link back" href="liste_utilisateur.php">Annuler</a>
    </form>
</body>
</html>