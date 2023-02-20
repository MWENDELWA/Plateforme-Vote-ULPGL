<?php

use App\connexion;

$title = "Info Electeur - ivote";
$styles = ['../assets/css/styles.css','../assets/css/user.css'];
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
                <div class="nav user-name">
                    <span> <i class="fas fa-user-circle"></i></span>
                   <span class="name">
                        MUMBERE Mwederwa Gloire
                    </span>
                </div>
                <div class="nav page-name">
                    <p>INFORMATIONS DE L’ÉLECTEUR</p>
                </div>
            </nav>
        </header>
        <main>
            <div class="logo-block">
                <img class="logo" src="../assets/img/app-logo.png" alt="App logo">
            </div>
            <div class="page-contents">
                <div class="user-info">
                    <div class="title">
                        <h1 class="page-title">Election du Porte Parole des Étudiant</h1>
                    </div>
                    <div class="centered-box">
                        <div class="user-image">
                            <span><i class="fas fa-user-circle"></i></span>
                        </div>
                        <div class="details">
                            <ul>
                                <li><span>MUMBERE Mwederwa Gloire</span></li>
                                <li>Matricule: 15325</li>
                                <li>Faculté: FSTA</li>
                                <li>Promotion: G3</li>
                                <li>Filaire: Science de l’ingenieur</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <a  class="btn" href="../template/vote.html">Suivant</a>
            </div>
        </main>
    </div>