<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="<?= $_ENV['BASE_PATH'] ?>/register" method="post">

        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" required>
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type=submit >S'inscrire</button>

        <?php if(!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error):?>
            <li>
            <?php echo htmlspecialchars($error)?> 
            </li>
            <?php endforeach ?>
        </ul>
        <?php endif;    
        ?>
                
            
        



    </form>


</body>

</html>