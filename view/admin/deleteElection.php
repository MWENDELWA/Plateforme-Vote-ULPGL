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
                            <li class="head-item">
                                <a href="<?= $router->url('settings',['id'=>$id])?>">Élection</a>
                            </li>
                            <li class="head-item">
                                <a href="#">Dates</a>
                            </li>
                            <li class="head-item">
                                <a href="#">Résultats</a>
                            </li>
                            <li class="head-item state-active">
                                <a href="delete-settings.html">Nettoyer / supprimer</a>
                            </li>
                        </ul>
                        <div class="tabs-body">
                            <div class="body-item">
                                <div class="content-row">
                                    <div class="content-col large">
                                        <div class="title">Effacer le scrutin</div>
                                        <div class="discription">
                                            Êtes-vous sûr de vouloir supprimer cette élection ? <br> Cette action n'est pas réversible.
                                            Si vous pensez avoir besoin de ces données à l'avenir, vous pouvez prendre une copie d'archive de cette élection. <br>
                                            Tapez les mots <span>"supprimer l'élection"</span> dans la case pour activer la suppression.
                                        </div>
                                        <div class="form-wrap">
                                            <div class="form-inner">
                                                <form id="form-setting" action="election-overview.html" method="post">
                                                    <div class="delete-validation-block">
                                                        <div class="form-item-delete">
                                                            <input type="text"  name="validate" equired>
                                                        </div>
                                                        <button type="submit" class="button">
                                                            Oui, je suis sûr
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
    </div>