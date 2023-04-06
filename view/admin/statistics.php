<?php
$title = "Statistiques de l'election";
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Model\votecandidat;
use App\Table\electionTable;
use App\Table\etudiantTable;
use App\Table\personneTable;
use App\Table\posteTable;
use App\Table\votecandidatTable;
use App\Table\voteExprimeTable;

Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
$etatElection = $election->getEtat();
// $afficheResult = false;
if($etatElection == "En cours"){
    $error = "vous ne pouvez pas visionner les resultats de cet election car il est encore en cours , veuillez stopper l'election pour visionner les resultats!!";
}else if($etatElection == "En construction" && (strtotime((string)($election->getDateFin())) < strtotime((string)date('Y-m-d H:i:s'))) ){
    $error = "cette election est encore en construction veuillez lancer l'election pour avoir acces au resultat du vote";
}else{

    $candidats = $electionTable->findCandidats($election);
    $voteExprimeTable = new voteExprimeTable(connexion::getPdo());
    $numberVoters = $voteExprimeTable->findNumberOfVoters($id);
    if($numberVoters == 0)
    {
        $error = "Aucun vote n'a etait effectuer pour cet election";
    }else{
       $voteExprimeTable->attribueVoixCandidats($candidats,$id);
       $votecandidat = new votecandidatTable(connexion::getPdo());
    }
}
?>
    <div class="content-wrap">
    <div class="sidebar">
            <div class="logo">
                <a href="adminhome.html">
                    <img src="../../assets/img/app-logo.png" alt="logo">
                </a>
            </div>
            <div class="nav">
                <div class="nav-block">
                    <div class="nav-title">Menu</div>
                    <div class="nav-items">
                        <div class="nav-item">
                            <a href="<?= $router->url('viewelection',['id'=>$id])?>">
                                <span class="uil uil-postcard"></span>
                                Aperçu
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="../election-settings/election-settings.html">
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
                        <div class="nav-item active">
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
                                support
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
                <div class="left">
                    <div class="uil uil-bars mobile-nav-button"></div>
                    <!-- For mobile nav-->
                    <div class="page-role"><?=$election->getDesignation()?></div>
                </div>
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
                <div class="nav-title">Statistiques de l'élection</div>
            </div>
            <div class="content-inner">
                <?php if(!isset($error)):?>
                <div class="statatistics-block">
                    <div class="content-row">
                        <div class="content-col large">
                            <div class="bars-items">
                                <?php foreach($candidats as $candidat):?>
                                <div class="progress-bar-item">
                                    <div class="head">
                                        <div class="left">
                                            <div class="name-btn">Nom</div>
                                            <p style="width: 90%;" data-value="<?= round(($votecandidat->findVoixCandidat($candidat->getMatricule(),$id)/$numberVoters)*100,3)?>"><?= $candidat->getNom()." ".$candidat->getPostNom()." ".$candidat->getPrenom()?></p>
                                        </div>
                                        <div class="voter-number"><?= $votecandidat->findVoixCandidat($candidat->getMatricule(),$id)?></div>
                                    </div>
                                    <progress max="100" value="<?= round(($votecandidat->findVoixCandidat($candidat->getMatricule(),$id)/$numberVoters)*100,3)?>" class="html5">
                                        <div class="progress-bar">
                                            <span style="width: 20%"><?= round(($votecandidat->findVoixCandidat($candidat->getMatricule(),$id)/$numberVoters)*100,3)?>%</span>
                                        </div>
                                    </progress>
                                </div>
                                <?php endforeach?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else:?>
                <div style="color:red">
                      <?=$error?>
                </div>
                <?php endif?>
            </div>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>