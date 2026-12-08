<?php
    function findUserByEmail($pdo,$email){
        $stmt =$pdo->prepare( 'SELECT * FROM Utilisateur WHERE email = ?'  );
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    function createUser($pdo, $nom, $email, $hash) {
        $stmt = $pdo->prepare('INSERT INTO Utilisateur(nom_utilisateur,email,mot_de_passe) VALUES (?,?,?)  ');
        $stmt->execute([$nom,$email,$hash]);
    }



?>