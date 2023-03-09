<?php
$title = 'Liste électeurs-ivote';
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
$etudiantTable = new etudiantTable(connexion::getPdo());
$id = (int)$params['id'];
$total = (int) $etudiantTable->numberEtudiant()['electeurs'];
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
                        <div class="nav-item active">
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
                            <a href="#">
                                <span class="uil uil-rocket"></span>
                                Lancer
                            </a>
                        </div>
                        <div class="nav-item">
                            <a href="#">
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
                <div class="page-role"><?=$election->getDesignation()?></div>
                <div class="page-role"></div>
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
                <div class="nav-title">Nouveaux Électeurs</div>
                <div class="nav-btns">
                    <a href="all-voters.html" class="nav-btn button-1">
                        Retour
                    </a>
                </div>
            </div>
            <div class="content-inner">
                <div class="election-block">
                    <div class="content-row">
                        <div class="content-col large">
                            <div class="form-wrap">
                                <div class="form-inner">
                                    <form id="form-setting" action="#" method="post">
                                        <div>
                                            <div class="form-item">
                                                <div class="title">Nom de l'électeur</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le nom de l'électeur" name="voter name" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Faculté de l'électeur</div>
                                                <div class="info">
                                                    <select id="dropdown" name="dropdown" class="form-control" required>
                                                        <option disabled="" selected="" value="">Selectionner la faculté de l'électeur</option>
                                                        <option value="1">FSTA</option>
                                                        <option value="2">FMED</option>
                                                        <option value="2">FD</option>
                                                        <option value="2">FSE</option>
                                                        <option value="2">FST</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Promotion</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre la promotion de l'électeur" name="Promotion name" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Matricule</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le matricule de l'électeur" name="matricule" value="" required>
                                                </div>
                                            </div>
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
    <script src="../../assets/js/main.js"></script>