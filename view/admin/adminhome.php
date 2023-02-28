<?php
$title = 'AdminHome - ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Table\personneTable;
use App\Table\userTable;

    $title = "AdminHome - ivote";
    Auth::checkAuth();
     $table = new personneTable(connexion::getPdo());
     $admin = $table->findPerson((int)$_SESSION['auth']);
     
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
                            <a href="adminhome.html">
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
                        <li class="head-item">
                            <a href="#">Vos Élections</a>
                        </li>
                    </ul>
                    <!-- Contents of the page -->
                </div>
            </div>
        </div>
    </div>