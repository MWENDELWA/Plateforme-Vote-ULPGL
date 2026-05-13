<?php
$title = 'Paramètres - ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Table\electionTable;
use App\Table\etudiantTable;
use App\Table\personneTable;
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
$primaryElections = $electionTable->findlElectionByType(1);
if(!empty($_POST)){
         $electionName = $_POST['election-name'];
         $nomConcepteur = $_POST['name'];
         $email = $_POST['email'];
         $electionDescription = isset($_POST['election_description'])?$_POST['election_description']:0;
         $typeTriageElection = isset($_POST['triageCandidatBy'])?$_POST['triageCandidatBy']:0;
         $electionType =(int)$_POST['electionType'];
         $electionPrincipaleId = (isset($_POST['principaleElection'])) ?$_POST['principaleElection'] :0;
         if($electionType == 2){
            $electionPrincipale = $electionTable->findElectionById($electionPrincipaleId);
            $association = $electionTable->testCombinaisonElection($electionPrincipale->getIdVote(),$election->getIdVote());
            if($association['found'] == '0'){
                $electionTable->updateCombinedElections($election->getIdVote(),$electionPrincipale->getDateDebut(),$electionPrincipale->getDateFin(),$electionPrincipale->getEtat());
                $electionTable->combinerElection($electionPrincipale->getIdVote(),$election->getIdVote());
            }else if($association['found']=='1'){
                $electionTable->updateCombinedElections($election->getIdVote(),$electionPrincipale->getDateDebut(),$electionPrincipale->getDateFin(),$electionPrincipale->getEtat());
            }
            
         }
         
         $electionTable->updateElectionByName($electionName,$electionDescription,$electionType,$typeTriageElection,$id);
         http_response_code(200);
         header('Location: '.$router->url('settings',['id'=>$id]));
         exit();
}else{
    $error = "l'enregistrement n'as pas ete effectuer";
}
?>
    <div class="content-wrap">
        <div class="sidebar">
            <div class="logo">
                <a href="adminhome.html">
                    <img src="../assets/img/app-logo.png" alt="logo">
                </a>
            </div>
            <div class="nav">
                <div class="nav-block">
                    <div class="nav-title">Menu</div>
                    <div class="nav-items">
                        <div class="nav-item active">
                            <a href="<?= $router->url('viewelection',['id'=>$id])?>">
                                <span class="uil uil-postcard"></span>
                                Aperçu
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url('settings',['id'=>$id])?>">
                                <span class="uil uil-setting"></span>
                                Paramètre
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?=$router->url('allposte',['id'=>$id])?>">
                                <span class="uil uil-signal-alt-3"></span>
                                Poste
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url("createcandidat",['id'=>$id])?>">
                                <span class="uil uil-user-plus"></span>
                                Candidat(e)s
                            </a>
                        </div>
                        <div class="nav-item">
                        <a href="<?= $router->url('allvoters',['id'=>$id])?>">
                                <span class="uil uil-users-alt"></span>
                                Électeurs
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url('urneoverview',['id'=>$id])?>">
                                <span class="uil uil-box"></span>
                                Urnes
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url("step1",['id'=>$id])?>">
                                <span class="uil uil-rocket"></span>
                                Lancer
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url("statistics",['id'=>$id])?>">
                                <span class="uil uil-comparison"></span>
                                Statistiques
                            </a>
                        </div>
                    </div>
                </div>
                <div class="nav-block">
                    <div class="nav-title">Votre compte</div>
                    <div class="nav-items">
                        <div class="nav-item">
                        <a href="<?= $router->url("adminhome")?>">
                                <span class="uil uil-dashboard"></span>
                                Dashboard
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="#">
                                <span class="uil uil-user"></span>
                                Détail du compte
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="#">
                                <span class="uil uil-archive"></span>
                                Historique
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="#">
                                <span class="uil uil-envelope-exclamation"></span>
                                suppoort
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url('adminLogout')?>">
                                <span class="uil uil-signout"></span>
                                Deconnexion
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="header">
                <div class="uil uil-bars mobile-nav-button"></div>
                <!-- For mobile nav-->
                <div class="page-role"><?=$election->getDesignation()?></div>
                <div class="right">
                    <span class="uil uil-user-circle"></span>
                    <div class="header-profile">
                        <div class="profile-name">
                        <?= $admin->getNom()." ".$admin->getPostNom()." ".$admin->getPrenom() ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-nav">
                <div class="nav-title">Paramètres</div>
            </div>
            <div class="content-inner">
                <div class="setting-block">
                    <div class="setting-tabs">
                        <ul class="tabs-head">
                            <li class="head-item state-active">
                                <a href="<?= $router->url('settings',['id'=>$id])?>">Élection</a>
                            </li>
                            <li class="head-item">
                                <a href="#">Dates</a>
                            </li>
                            <li class="head-item">
                                <a href="#">Résultats</a>
                            </li>
                            <li class="head-item">
                                <a href="<?= $router->url("delete",['id'=>$id])?>">Nettoyer / supprimer</a>
                            </li>
                        </ul>
                        <div class="tabs-body">
                            <div class="body-item">
                                <div class="content-row">
                                    <div class="content-col large">
                                        <div class="title">Détails du scrutin</div>
                                        <div class="form-wrap">
                                            <div class="form-inner">
                                                <form id="form-setting" action="<?= $router->url("settings",['id'=>$id])?>" method="post">
                                                    <div class="form-item">
                                                        <div class="title">Titre</div>
                                                        <div class="info">
                                                            <input type="text" placeholder="Nom de l'election" name="election-name" value="<?= $election->getDesignation()?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-item column">
                                                        <div class="item">
                                                            <div class="title">Nom de contact</div>
                                                            <div class="info">
                                                                <input type="text" placeholder="Votre nom" name="name" value="<?=$admin->getNom()?>" >
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <div class="title">Email de contact</div>
                                                            <div class="info">
                                                                <input type="email" placeholder="email" name="email" value="<?=$admin->getEmail()?>" >
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-item">
                                                        <div class="title">Décrivez brièvement votre élection</div>
                                                        <div class="info">
                                                            <textarea id="election_description" placeholder="Décrivez brièvement votre élection" name="election_description" rows="7"><?= $election->getDescription()?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-item">
                                                        <div class="title">Selectionner le type de l'election</div>
                                                        <div class="info">
                                                            <select name="electionType" id="">
                                                                <option value="0" <?php if($election->getElectionType() == 0 ):?> selected <?php endif?>>Election Unique</option>
                                                                <option value="1"<?php if($election->getElectionType() == 1):?> selected <?php endif?>>Election Primaire</option>
                                                                <?php if(!empty($primaryElections)):?>
                                                                <option value="2"<?php if($election->getElectionType() == 2 ):?> selected <?php endif?>>Election secondaire</option>
                                                                <?php endif?>
                                                            </select>
                                
                                                        </div>
                                                    </div>
                                                    <div class="form-item">
                                                    <?php if(!empty($primaryElections)):?>
                                                        <div class="title">Selectionner l'election principale si votre election est secondaire</div>
                                                        <div class="info">
                                                            <select name="principaleElection" id="">
                                                                <?php foreach($primaryElections as $election) :?>
                                                                <option value=<?= $election->getIdVote()?>><?= $election->getDesignation()?></option>
                                                                <?php endforeach?>
                                                            </select>
                                                        </div> <br>
                                                        <div class="title">Selectionner le type de triage des candidats pour cette election</div>
                                                        <div class="info">
                                                            <select name="triageCandidatBy" id="">
                                                                <option value="0" <?php if((int)$election->getElectionTriage() == 0 ):?> selected <?php endif?>>tous</option>
                                                                <option value="1"<?php if((int)$election->getElectionTriage() == 1):?> selected <?php endif?>>faculte</option>
                                                                <option value="2"<?php if((int)$election->getElectionTriage() == 2 ):?> selected <?php endif?>>promotion</option>
                                                            </select>
                                                        </div>
                                                    <?php endif?>
                                                    </div>
                                                    <div class="form-item">
                                                        <button type="submit" class="button save-form">
                                                            <span class="uil uil-check"></span>
                                                            Enregistrer
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>