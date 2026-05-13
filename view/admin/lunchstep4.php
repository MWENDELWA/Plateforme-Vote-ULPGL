<?php
$title = "Etape 3 lancer élection - ivote";
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Table\electionTable;
use App\Table\personneTable;
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
// dd($_POST);
if(!empty($_POST) && $_POST['lance'] == "1"){
    
    if($election->getElectionType() == 0){
        $electionTable->setEtat($id,"En cours");
        http_response_code(200);
        header("Location: ".$router->url("electionlunch",['id'=>$id]));
        exit();
    }else if($election->getElectionType() == 2){
        http_response_code(200);
        header("Location: ".$router->url("step4",['id'=>$id])."?message=cette election se lance directement lors du lancement du principale election auquel il est associe");
        exit();
    }else if($election->getElectionType() == 1){
        $electionTable->setEtat($id,"En cours");
        $electionsAssociateWith = $electionTable->findAllElectionAssociateWith($election->getIdVote());
        
        if(!empty($electionsAssociateWith))
        {
             foreach($electionsAssociateWith as $electionAssociate){
                $electionTable->updateCombinedElections($electionAssociate->getIdVote(),$election->getDateDebut(),$election->getDateFin(),"En cours");
             }
            //  dd($electionsAssociateWith);
             http_response_code(200);
             header("Location: ".$router->url("viewelection",['id'=>$id]));
            
             exit();
             
        }
    }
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
                <div class="nav-title">Lancer élection</div>
            </div>
            <div class="content-inner">
                <div class="launch-block">
                    <div class="content-row">
                        <?php if(isset($_GET['message'])):?>
                            <div class="alert" style="color:red"><?= $_GET['message']?></div>
                        <?php endif?>
                        <div class="content-col large">
                            <div class="launch-steps">
                                <div class="launch-step verify-details">Vérifier les détails</div>
                                <div class="launch-step check-position">Vérifier la position</div>
                                <div class="launch-step terms">Modalités</div>
                                <div class="launch-step publish active">Lancement</div>
                            </div>
                            <div class="launch-items">
                                <form  id="formElection" action="<?= $router->url("step4",['id'=>$id])?>" method="post">
                                    <div class="launch-item publish active">
                                        <div class="title">
                                            Vous êtes prêt à lancer votre élection
                                            <input type="hidden" name="lance" value="1">
                                        </div>
                                        <button type="submit" class="button save-form" >
                                            Lancer l'élection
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
    <script src="../js/main.js"></script>