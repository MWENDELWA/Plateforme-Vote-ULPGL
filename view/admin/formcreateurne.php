<?php
$title = 'Creer urnes-ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\security\machineDontAllow;
use App\Table\tableUrne;
use App\Table\electionTable;
use App\Table\personneTable;
use App\Table\tablePointVote;
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
if(!empty($_POST)){
    try{
        $electionTable = new electionTable(connexion::getPdo());
        $nom = $_POST['nom'];
        $adressePysique = $_POST['adressephysique'];
        $status = $_POST['status'];
        $urneTable = new tableUrne(connexion::getPdo());
        $tablePointVote = new tablePointVote(connexion::getPdo());
        $adresseIp =  $_SERVER['REMOTE_ADDR'];
        $statusPointDeVote =  $tablePointVote->getStatusPointVote($adresseIp); //essaye de savoir si la machine a un jour ete configurer si non on lance une exeception qui sera capturer pour un enregistrement dans la base de donne de la machine
        
        $urne = $urneTable->findUrneByIp($adresseIp);
        $match = $urneTable->testAssociation($election->getIdVote(),$urne->getIdPointVote());
        $lastElection = $urneTable->getLastElection($urne->getIdPointVote(),$election->getIdVote());
        if($match['found'] != '0' && is_bool($lastElection)){
            $urneTable->updateUrne($nom,$adresseIp,$adressePysique,(int)$status);
            // $urneTable->associeElectionUrne($election->getIdVote(),$urne->getIdPointVote());
            http_response_code(200);
            header('Location:'.$router->url('urneoverview',['id'=>$id]));
            exit();
        }
        else if($match['found']=='0'){
            if(is_bool($lastElection)){
                $urneTable->updateUrne($nom,$adresseIp,$adressePysique,(int)$status);
                $urneTable->associeElectionUrne($election->getIdVote(),$urne->getIdPointVote());
                http_response_code(200);
                header('Location:'.$router->url('urneoverview',['id'=>$id]));
                exit();
            }
            else if(($lastElection->getEtat() != "En cours")){
                $urneTable->updateUrne($nom,$adresseIp,$adressePysique,(int)$status);
                $urneTable->associeElectionUrne($election->getIdVote(),$urne->getIdPointVote());
                http_response_code(200);
                header('Location:'.$router->url('urneoverview',['id'=>$id]));
                exit();
            }else{
                
                $error = $election->getDesignation();
                header('Location: '.$router->url('urneoverview',['id'=>$id])."?error=".$error);
                exit();
            }
        }else{
                if($lastElection->getEtat() != "En cours"){
                    $urneTable->updateUrne($nom,$adresseIp,$adressePysique,(int)$status);
                    $succes = "attribution avec succes";
                    header('Location: '.$router->url('urneoverview',['id'=>$id])."?success=".$succes);
                    exit();
                }else{
                    $error = $election->getDesignation();
                    header('Location: '.$router->url('urneoverview',['id'=>$id])."?error=".$error);
                    exit();
                }

            }
    }catch(machineDontAllow $e){
            $nom = $_POST['nom'];
            $adressePysique = $_POST['adressephysique'];
            $status = $_POST['status'];
            $adresseIp =  $_SERVER['REMOTE_ADDR'];
            $urneTable = new tableUrne(connexion::getPdo());
            $tablePointVote = new tablePointVote(connexion::getPdo());
            $election = $electionTable->findElectionById($id);
            $urneTable->createUrne($nom,$adresseIp,$adressePysique,(int)$status);
            $urne = $urneTable->findUrneByIp($adresseIp);
            $urneTable->associeElectionUrne($election->getIdVote(),$urne->getIdPointVote());
            http_response_code(200);
            header('Location: '.$router->url('urneoverview',['id'=>$id]));
            exit();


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
                <div class="nav-title">Créer Urnes</div>
                <div class="nav-btns">
                </div>
            </div>
            <div class="content-inner">
                <div class="election-block">
                    <div class="content-row">
                        <div class="content-col large">
                            <div class="form-wrap">
                                <div class="form-inner">
                                    <form id="form-setting" action="<?= $router->url('createurne',['id'=>$id])?>" method="post">
                                        <div class="form-item column">
                                            <div class="item">
                                                <div class="title">Nom</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entrer le nom de l'urne" name="nom" value="" required>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="title">Adresse Physique</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entrer l'adresse physique de l'urne" name="adressephysique" value="" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <div class="title">Type de l'urnes</div>
                                            <div class="info">
                                                <select id="dropdown" name="status" class="form-control" required>
                                                    <option disabled="" selected="" value="">Selectioner le type de l'urne</option>
                                                    <option value="2">Urne à voter</option>
                                                    <option value="1">Urne à verification</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <button type="submit" class="button save-form">
                                                <span class="uil uil-check"></span>
                                                Créer Urne
                                            </button>
                                            <button class="button">
                                                <a href="create-election.html">Annuler</a>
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