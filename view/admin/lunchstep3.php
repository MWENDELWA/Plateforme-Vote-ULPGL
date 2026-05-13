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
                        <div class="content-col large">
                            <div class="launch-steps">
                                <div class="launch-step verify-details">Vérifier les détails</div>
                                <div class="launch-step check-position">Vérifier la position</div>
                                <div class="launch-step terms active">Modalités</div>
                                <div class="launch-step publish">Lancement</div>
                            </div>
                            <div class="launch-items">
                                <div class="launch-item terms active">
                                    <div class="title">Condition & Modalités</div>
                                    <div class="launch-messages">
                                        <div class="warnning-message"></div>
                                    </div>
                                    <div class="change-list">
                                        <div class="change-item">
                                           <div class="change-title">
                                            Vous <span>ne pourrez pas changer</span> après le lancement de votre élection:
                                           </div>
                                           <div class="change-text">
                                            <ul>
                                                <li>Modifier la date de début de l'élection</li>
                                            </ul>
                                            Si vous souhaitez modifier ces éléments, vous devrez annuler l'élection et la recréer (aucun remboursement n'est accordé pour les élections lancées à la suite d'une erreur de l'utilisateur).
                                           </div>
                                        </div>
                                        <div class="change-item">
                                            <div class="change-title">
                                                Vous <span>pourrez changer</span> après le lancement de votre élection:
                                            </div>
                                            <div class="change-text">
                                                <ul>
                                                    <li>Ajouter, modifier ou supprimer les postes</li>
                                                    <li>Ajouter, modifier ou supprimer des postes Candidats</li>
                                                    <li> Ajouter, modifier et supprimer des électeurs</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="terms-checkbox" onclick="check()" spellcheck="false">
                                        <label for="terms-checkbox">Je comprends les options qui s'offrent à moi après le lancement de l'élection.</label>
                                    </div>
                                    <a class="button save-form step-btn hide" id="hide" href="<?= $router->url("step4",['id'=>$id])?>">
                                        Suivant
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/main.js"></script>
