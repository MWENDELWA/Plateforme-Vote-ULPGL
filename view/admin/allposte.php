<?php
use App\Auth;
use App\Table\personneTable;
use App\connexion;
use App\Table\posteTable;
use App\Table\electionTable;

$title = 'Poste -ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$id = (int)$params['id'];
$electionTable = new electionTable(connexion::getPdo());
$election = $electionTable->findElectionById($id);
$posteTable = new posteTable(connexion::getPdo());
$postes = $posteTable->getAllPost($id);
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
                <div class="nav-title">Postes</div>
                <div class="nav-btns">
                    <a href="<?= $router->url("createposte",['id'=>$id]) ?>" class="nav-btn button-1">
                        <span class="uil uil-plus"></span>
                        Ajouter une Nouvelle position
                    </a>
                </div>
            </div>
            <div class="content-inner">
                <div class="position-block">
                    <div class="content-table-wrap">
                        <table class="position-table content-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Numéro</th>
                                    <th>Nom du poste</th>
                                    <th>Nomber du siège à remplir</th>
                                    <th>Obligatoire</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($postes)):?>
                                    <?php foreach($postes as $poste):?>
                                <tr>
                                    <td class="text-center"><?= $poste->getId()?></td>
                                    <td><?=$poste->getNom()?></td>
                                    <td><?= $poste->getSiege()?></td>
                                    <td class="text-center"><?php if((int)$poste->getStatusposte() >= 1):?>
                                    ✔
                                    <?php else:?>
                                        No
                                        <?php endif?>
                                </td>
                                    <td class="position-action-btns action-btns">
                                        <div class="dropdown-btns">
                                            <div class="dropdown-btn">
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                            </div>
                                            <!-- <div class="dropdown-list">
                                                <a href="#">
                                                    <span class="uil uil-file-alt"></span>
                                                    Editer
                                                </a>
                                                <a href="#">
                                                    <span class="uil uil-plus"></span>
                                                    Dupliquer
                                                </a>
                                                <a href="#">
                                                    <span class="uil uil-trash"></span>
                                                    Supprimer
                                                </a>
                                            </div> -->
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach?>
                                <?php endif?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>