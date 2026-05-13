<?php
$title = 'Ajouter urnes-ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Table\tableUrne;
use App\Table\personneTable;
Auth::checkAuth();
$id=$params['id'];
$urneTable = new tableUrne(connexion::getPdo());
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$urneTable = new tableUrne(connexion::getPdo());
$urnes = $urneTable->findAllUrnesForElection($id); 
if(!empty($_GET['error'])){
    $error = $_GET['error'];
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
                            <a href="<?= $router->url('settings',['id'=>$id])?>">
                                <span class="uil uil-setting"></span>
                                Paramètre
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="<?= $router->url("createcandidat",['id'=>$id])?>">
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
                        <div class="nav-item active">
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
                <div class="nav-title">Aperçu urnes</div>
                <div class="nav-btns">
                    <a href="<?= $router->url('createurne',['id'=>$id])?>" class="nav-btn button">
                        <span class="uil uil-plus"></span>
                        Ajouter les urnes 
                    </a>
                </div>
            </div>
            <div class="content-inner">
                <div class="dashboard-block">
                    <ul class="tabs-head">
                        <li class="head-item active">
                            <a href="#">Les urnes associent à cette élection</a>
                        </li>
                    </ul>
                    <?php if(isset($error)):?>
                <div class="alert-danger" style="color:red">
                      <?= "cette machine ne peut etre associe ". $error." car deja associe a une autre election" ?>
                </div>
                <?php endif?>
                    <!-- Contents of the page -->
                    <div class="tabs-body">
                        <?php foreach($urnes as $urne) :?>
                        <div class="content-row">
                            <a href="#" class="content-col smallest">
                                <div class="election-block">
                                    <div class="label-wrap">
                                        <!-- Type of the urne -->
                                        <div class="label live"><?= $urne->getStatusFormatter()?></div>
                                    </div>
                                    <div class="name"><?= $urne->getNom()?></div>
                                    <div class="description"><?= $urne->getAdressePysique()?></div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>