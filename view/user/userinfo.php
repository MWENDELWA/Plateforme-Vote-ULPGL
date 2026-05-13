<?php

use App\Auth;
use App\connexion;
use App\Table\etudiantTable;
use App\Table\voteExprimeTable;
use App\Table\electionTable;

$title = "Info Electeur - ivote";
$styles = ['../assets/css/styles.css','../assets/css/user.css'];
Auth::startSession();
Auth::checkMatriculeAuth();
if(isset($_SESSION['matricule'])){
    $matricule = (int)htmlentities($_SESSION['matricule']);
    if(is_integer($matricule) && $matricule != 0){
        try{
            $table = new etudiantTable(connexion::getPdo());
            $etudiant = $table->findEtudiantByMatricule($matricule);
            
            $tableElection = new electionTable(connexion::getPdo());
            $election = $tableElection->findElectionByIp($_SERVER['REMOTE_ADDR']);
            $electionI =(int)$election->getIdVote();
            $tableVoteExprime = new voteExprimeTable(connexion::getPdo());
            $voteEtudiant = $tableVoteExprime->findVoteByEtudiant($etudiant->getMatricule(),$election->getIdVote());
            if($voteEtudiant == false){
                if($election->getElectionType()==1){
                     $electionAssociees = $tableElection->findAllElectionAssociateWith($election->getIdVote());
                     foreach($electionAssociees as $associateElection){
                        $tableVoteExprime->exprimeVote($matricule,$associateElection->getIdVote());
                     }
                }
                $tableVoteExprime->exprimeVote($matricule,$electionI);
                $message = htmlentities(" peut aller voter");
            }else{
                $message =htmlentities(" a deja voter");
                
                header('Location:'.$router->url('logout')."?message=$message"."&success=0");
                exit();
            }
            
        }catch(Exception $e){
           
            http_response_code(301);
            header("Location:".$router->url('home')."?error=matricule not found");
            exit();
        }
}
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
                        <h1 class="page-title"><?= $election->getDesignation()?></h1>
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
                
                <a  class="btn" href="<?= $router->url('logout')."?message=$message"."&success=1"?>">Suivant</a>
            </div>
        </main>
    </div>