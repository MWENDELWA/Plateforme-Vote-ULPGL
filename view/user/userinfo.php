<?php

use App\Auth;
use App\connexion;
use App\Table\etudiantTable;

$title = "Info Electeur - ivote";
$styles = ['../assets/css/styles.css','../assets/css/user.css'];
if(isset($_POST['matricule'])){
    $matricule = (int)htmlentities($_POST['matricule']);
    if(is_integer($matricule) && $matricule != 0){
        try{
            $table = new etudiantTable(connexion::getPdo());
            $etudiant = $table->findEtudiantByMatricule($matricule);
            Auth::startSession();
            $_SESSION['authVote'] = $matricule;
        }catch(Exception $e){
            http_response_code(301);
            header("Location:".$router->url('home')."?error=matricule not found");
            exit();
        }
}
}else{
    Auth::startSession();
    Auth::checkVoteAuth();
}

?>
    <div class="container">
        <header>
            <nav>
                <div class="nav user-name">
                    <span> <i class="fas fa-user-circle"></i></span>
                   <span class="name">
                        <?=$etudiant->getNom()?> <?= $etudiant->getPostNom()?> <?=$etudiant->getPrenom()?>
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
                                <li><span><?= $etudiant->getNom()?> <?= $etudiant->getPostNom()?> <?= $etudiant->getPrenom()?></span></li>
                                <li>Matricule: <?=$etudiant->getMatricule()?></li>
                                <li>Faculté: <?= $etudiant->getFaculte()?></li>
                                <li>Promotion: <?= $etudiant->getPromotion()?></li>
                                <li>Filaire: <?= $etudiant->getFiliaire()?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <a  class="btn" href="<?= $router->url('userVote')?>">Suivant</a>
            </div>
        </main>
    </div>