<?php

use App\connexion;

$title = "AdminHome - ivote";
$matricule = (int)htmlentities($_POST['matricule']);
if(is_integer($matricule) && $matricule != 0){
    $pdo = connexion::getPdo();
    $query = $pdo->query("SELECT personnes.nom ,personnes.postNom,personnes.prenom ,personnes.sexe FROM personnes INNER JOIN etudiants ON 
    personnes.idPers = etudiants.idPers WHERE etudiants.matricule = $matricule ");
    $result = $query->fetch(PDO::FETCH_ASSOC);
    if(!$result){
        http_response_code(301);
        header("Location:".$router->url('home')."?error=matricule not found");
        exit();
    }
}


?>
    <div class="container">
        <header>
            <nav>
    
            </nav>
        </header>
        <main>
            <h1 style="text-align: center; font-size: 48px;" >Bienvenue <?= $result['sexe'] == 'M'? "Mr" : "Md"?> <?= $result['nom'] ?></h1>
        </main>
    </div>