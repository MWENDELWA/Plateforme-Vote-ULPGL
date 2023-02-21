<?php
use App\Auth;
use App\Table\etudiantTable;
use App\connexion;
use App\security\forbiddenElection;
use App\Table\electionTable;

$title = "Elections - ivote";
$styles = ['../assets/css/styles.css','../assets/css/user.css'];
$hrefFavcon = "../assets/img/favicon.jpg";
$fontAwesome['rel'] =  "stylesheet";
$fontAwesome['href'] = "https://use.fontawesome.com/releases/v5.8.2/css/all.css";
$fontAwesome['integrity'] ="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay";
$fontAwesome['anonymous'] = "anonymous";
 Auth::startSession();
 Auth::checkVoteAuth();
 $matricule = $_SESSION['authVote'];
 try{
    $tableEtudiant = new etudiantTable(connexion::getPdo());
    $etudiant = $tableEtudiant->findEtudiantByMatricule($matricule);
    $tableElection = new electionTable(connexion::getPdo());
    $election = $tableElection->findElectionByIp($_SERVER['REMOTE_ADDR']);
    /**
     * @var Etudiant
     */
    $candidats = $tableElection->findCandidats($election);
 }catch(forbiddenElection $e){
    http_response_code(301);
    header("Location:".$router->url('home')."?error=ne peut effectuer un vote");
    exit();
 }catch(Exception $e){
    http_response_code(301);
    header("Location:".$router->url('home')."?error=ne peut effectuer un vote");
    exit();
 }


?>
    <div class="container">
        <header>
            <nav>
                <div class="nav user-name voter-name">
                    <p class="election-name"><?= $election->getDesignation()?></p>
                    <span>
                        <i class="fas fa-user-circle"></i>
                        <span class="name"><?= $etudiant->getNom()?> <?= $etudiant->getPostNom()?> <?= $etudiant->getPrenom()?></span>
                    </span>
                </div>
                <div class="nav page-name">
                    <p>PRÉVISIONS </p>
                </div>
            </nav>
        </header>
        <main>
            <div class="logo-block">
                <img class="logo" src="../assets/img/app-logo.png" alt="App logo">
            </div>
            <div class="page-contents">
                <div class="candidates-info">
                    <div class="title">
                        <h1 class="page-title"><?= $election->getDesignation()?></h1>
                        <p class="time"><?= date("d/m/Y  h:i:sa")?></p>
                    </div>
                    <div class="box">
                            <?php foreach($candidats as $candidat):?>
                        <div class="centered-box">
                            <div class="candidates-box">
                                <div class="candidates">
                                  <div class="candidate">
                                        <img src="<?=$candidat->getIcone()?>" alt="candidate 1">
                                        <p class="candidate-name"><?= $candidat->getNom()?> <?= $candidat->getPostNom()?> <?= $candidat->getPrenom()?></p>
                                        <span class="description"><?= $tableEtudiant->findCommentEtudiant($candidat->getMatricule())?></span>
                                    </div>
                                    <?php if(!empty($suppleants = $tableEtudiant->findSuppleants($election,$candidat->getMatricule()))):?>
                                        <?php foreach($suppleants as $suppleant):?>
                                    <div class="candidate">
                                        <img src="<?= $suppleant->getIcone()?>" alt="candidate 1">
                                        <p class="candidate-name"><?= $suppleant->getNom()?> <?= $suppleant->getPostNom()?> <?= $suppleant->getPrenom()?></p>
                                        <span class="description"><?=  $tableEtudiant->findCommentEtudiant($suppleant->getMatricule())?></span>
                                    </div>
                                    <?php endforeach ?>
                                    <?php endif?>
                                </div>
                                <a  class="btn vote" href="../template/vote.html">choisir</a>
                            </div>
                        </div>
                            <?php endforeach ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
