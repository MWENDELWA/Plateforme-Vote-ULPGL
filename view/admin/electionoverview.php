<?php
$title = 'Administration élection - ivote';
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
$elections = $electionTable->findAllElection();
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
                    <div class="nav-title">Votre compte</div>
                    <div class="nav-items">
                        <div class="nav-item active">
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
                <div></div>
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
                <div class="nav-title">Dashboard</div>
                <div class="nav-btns">
                    <a href="<?= $router->url('adminCreateElection')?>" class="nav-btn button">
                        <span class="uil uil-plus"></span>
                        Ajouter une Nouvelle Élection
                    </a>
                </div>
            </div>
            <div class="content-inner">
                <div class="dashboard-block">
                    <ul class="tabs-head">
                        <li class="head-item active">
                            <a href="#">Vos Élections</a>
                        </li>
                    </ul>
                    <!-- Contents of the page -->
                    <div class="tabs-body">
                        <?php foreach($elections as $election):?>
                        <div class="content-row">
                            <a href="<?= $router->url('viewelection',['id'=>$election->getIdVote()])?>" class="content-col smallest">
                                <div class="election-block">
                                    <div class="label-wrap">
                                        <!-- When election launch chamge en construction to En direct -->
                                        <div class="label live"><?= $election->getEtat()?></div>
                                    </div>
                                    <div class="name"><?= $election->getDesignation()?></div>
                                    <div class="description"><?= $election->getDescription()?></div>
                                    <div class="progress-wrap">
                                        <div class="status">
                                            <span>100%</span>
                                            terminé
                                        </div>
                                        <div class="progress-block">
                                            <div class="progress-inner"></div>
                                        </div>
                                    </div>
                                    <div class="date">
                                        <div class="start"><?= $election->getDateDebut()?></div>
                                        <div class="end"> <?= $election->getDateFin()?></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>