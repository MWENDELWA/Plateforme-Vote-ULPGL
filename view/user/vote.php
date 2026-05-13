<?php
use App\Auth;
use App\Table\etudiantTable;
use App\connexion;
use App\security\forbiddenElection;
use App\Table\electionTable;
use App\Table\voteExprimeTable;

$title = "Elections - ivote";
$styles = ['../assets/css/styles.css','../assets/css/user.css'];
$hrefFavcon = "../assets/img/favicon.jpg";
$fontAwesome['rel'] =  "stylesheet";
$fontAwesome['href'] = "https://use.fontawesome.com/releases/v5.8.2/css/all.css";
$fontAwesome['integrity'] ="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay";
$fontAwesome['anonymous'] = "anonymous";
$boostrap['href'] = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" ;
$boostrap['rel']="stylesheet";
$boostrap['integrity'] = "sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD";
$boostrap["anonymous"]="anonymous";

 Auth::startSession();
 Auth::checkVoteAuth();
 $matricule = $_SESSION['authVote'];

 try{
    $tableEtudiant = new etudiantTable(connexion::getPdo());
    $etudiant = $tableEtudiant->findEtudiantByMatricule($matricule);
    $tableElection = new electionTable(connexion::getPdo());
    $election = $tableElection->findElectionByIp($_SERVER['REMOTE_ADDR']);
    $electionId = $election->getIdVote();
    $candidats = $tableElection->findCandidats($election);
    
if(!empty($_POST)){
    $electionAssocies = $tableElection->findAllElectionAssociateWith($electionId);
    if(!empty($electionAssocies)){
        
        $electionPrincipale = $election;
        if(isset($_POST['page'])){
            $page =(int)$_POST['page'];
            $voteExprime = new voteExprimeTable(connexion::getPdo());
            $voteEtudiant = $voteExprime->findVoteByEtudiant($matricule,$electionPrincipale->getIdVote());
           
            if($voteEtudiant->getReponse() != null){
                    $size = sizeof($electionAssocies);
                   
                    if($page < $size){
                        
                        $election = $electionAssocies[$page];
                        $voteEtudiant = $voteExprime->findVoteByEtudiant($matricule,$election->getIdVote());
                        $electionId = $election->getIdVote();
                        if($voteEtudiant->getReponse() == null){
                            $reponse = password_hash($_POST['matriculeCandidatVote'],PASSWORD_BCRYPT);
                            $voteExprime->updateVote($matricule,$electionId,$reponse);
                        }
                        if(($page + 1) < $size){
                            $page = $page +1;
                            $election = $electionAssocies[$page];
                            $electionId = $election->getIdVote();
                        }else if($page >= $size){
                    
                            $electionAssocies = [];
                        }
                        
                    }
                    
            }
            } else{
                $page =0;
                $voteExprime = new voteExprimeTable(connexion::getPdo());
                $voteEtudiant = $voteExprime->findVoteByEtudiant($matricule,$electionPrincipale->getIdVote());
                if($voteEtudiant->getReponse() == null){
                    
                    $reponse = password_hash($_POST['matriculeCandidatVote'],PASSWORD_BCRYPT);
                    $voteExprime->updateVote($matricule,$electionId,$reponse);
                    $election = $electionAssocies[$page];
                    $electionId = $election->getIdVote();
                }
        }
    }
}
    /**
     * @var Etudiant
     */
    if($election->getElectionTriage() == 0){
        $candidats = $tableElection->findCandidats($election);
     }else if($election->getElectionTriage() == 1){
        $candidats = $tableElection->findCandidats($election,$etudiant->getFaculte());
     }else if($election->getElectionTriage()==2){
        $candidats = $tableElection->findCandidats($election,$etudiant->getPromotion());
     }
    $voteExprime = new voteExprimeTable(connexion::getPdo());
    $voteEtudiant = $voteExprime->findVoteByEtudiant($matricule,$electionId);
    if($voteEtudiant == false){
        $message = htmlentities("vous n'avez pas droit au vote");
        header('Location:'.$router->url('logout')."?message=$message"."&success=0");
        exit();
        
    }else if($voteEtudiant->getReponse() != null){
        if(isset($electionPrincipale)){
            $message = "Vote effectuer avec succes";
            header('Location:'.$router->url('logout')."?message=$message"."&success=1");
            exit();
        }else{
            $message = htmlentities("vous avez deja voter");
            header('Location:'.$router->url('logout')."?message=$message"."&success=0");
            exit();
        }
    }
   
    if(!empty($_POST) && isset($_POST['matriculeCandidatVote']) && empty($electionAssocies)){
            if($voteEtudiant->getReponse() == null){
                // dd("her");
                $reponse = password_hash($_POST['matriculeCandidatVote'],PASSWORD_BCRYPT);
                $voteExprime->updateVote($matricule,$electionId,$reponse);
                $message = "Vote effectuer avec succes";
                header('Location:'.$router->url('logout')."?message=$message"."&success=1");
                exit();
                
            }
    }
//     if(!empty($_POST) && isset($_POST['matriculeCandidatVote']) && !empty($electionAssocies)){
//         if($voteEtudiant->getReponse() == null){
           
//             $reponse = password_hash($_POST['matriculeCandidatVote'],PASSWORD_BCRYPT);
//             $voteExprime->updateVote($matricule,$electionId,$reponse);
//         }
// }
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
                                       <div class="candidate-img">
                                            <img src="<?= $candidat->getIcone()?>" alt="candidate-img" width="150">
                                        </div>
                                        <p class="candidate-name"><?= $candidat->getNom()?> <?= $candidat->getPostNom()?> <?= $candidat->getPrenom()?></p>
                                        <span class="description"><?= $tableEtudiant->findCommentEtudiant($candidat->getMatricule(),$election->getIdVote())?></span>
                                    </div>
                                    <?php if(!empty($suppleants = $tableEtudiant->findSuppleants($election,$candidat->getMatricule()))):?>
                                        <?php foreach($suppleants as $suppleant):?>
                                    <div class="candidate">
                                        <div class="candidate-img">
                                            <img src="<?= $candidat->getIcone()?>" alt="candidate-img" width="150">
                                        </div>
                                        <p class="candidate-name"><?= $suppleant->getNom()?> <?= $suppleant->getPostNom()?> <?= $suppleant->getPrenom()?></p>
                                        <span class="description"><?=  $tableEtudiant->findCommentEtudiant($suppleant->getMatricule(),$election->getIdVote())?></span>
                                    </div>
                                    <?php endforeach ?>
                                    <?php endif?>
                                </div>
                                <button class="d-block  btn btn-success mx-auto" id="btnC" data-bs-toggle="modal" data-bs-target="#confirm" href="<?= $candidat->getMatricule()?>" hrefSupp="a">Choisir</button>
                            </div>
                        </div>
                            <?php endforeach ?>
                    </div>                    
                </div>
                <div class="modal" id="confirm" aria-hidden="true" role='modal' aria-modal='false'>
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" aria-labelledby="validation">
                                    Voulez-vous vraiment choisir les canditat(e)s suivant ? 
                                </h5>
                                <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                            </div>
                            <div class="modal-body" aria-describedby="content">
                                <div class="centered-box">
                                    <div class="candidates-box">
                                        <div class="candidates" id="candidates">
                                          
                                    </div>
                                </div>
                            </div>
                            <?php if(empty($electionAssocies)): ?>
                            <div class="modal-footer">
                                <form action="<?=$router->url('userVote') ?>" method = "POST" class="mx-auto">
                                    <input type="text" id ="matrCand" name="matriculeCandidatVote" value=" "style="display: none;">
                                    <button class="btn btn-success" data-bs-dismiss="modal">Enregistrez votre choix</button>
                                </form>
                            </div>
                            <?php endif?>
                            <?php if(!empty($electionAssocies)):?>
                            <div class="modal-footer">
                                <form action="<?=$router->url('userVote') ?>" method = "POST" class="mx-auto">
                                    <input type="text" id ="matrCand" name="matriculeCandidatVote" value=" "style="display: none;">
                                    <input type="text" id ="matrCand" name="page" style="display: none;" value=<?=$page?>>
                                    <button class="btn btn-success" data-bs-dismiss="modal">Enregistrez votre choix</button>
                                </form>
                            </div>
                            <?php endif?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Mon Jquery Link -->
    <script src="jquery-3.6.3.min.js"></script>
        <!-- Mon Js Link --> 
        <script src="candidat.js">
    </script>
        <!-- Js Link -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" 
    crossorigin="anonymous"></script>
    <?php $pageScriptFront ?>
    
