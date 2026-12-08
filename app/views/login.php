<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    
    <form action="<?= $_ENV['BASE_PATH'] ?>/login" method='post'>

        <div>
            <label for="email"> Email</label> 
            <input type="email" id="email" name="email">
        </div>
        <div>
            <label for="password"> Mot de passe</label> 
            <input type="password" id="password" name="password">
        </div>
        <button type='submit'>Se connecter</button>

        <?php if(!empty($errors)):?>
            <ul>
                <?php foreach ($errors as $error):?>
                <li><?php echo $error?></li>
                <?php endforeach?>
            </ul>
        <?php endif?>


    </form>


</body>
</html>