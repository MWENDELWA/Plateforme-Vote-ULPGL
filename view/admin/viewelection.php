<?php
$title = 'Visualisation election';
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
$candidat = count($electionTable->findCandidats($election));
$date = new DateTimeImmutable((string)$election->getDateDebut());
$dateFin = new DateTimeImmutable((string)$election->getDateFin());
$etudiantTable = new etudiantTable(connexion::getPdo());
$numberEtudiant = $etudiantTable->numberEtudiant();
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
                <div class="nav-title">Aperçu de l'élection</div>
            </div>
            <div class="content-inner">
                <div class="dashboard-block">
                    <div class="content-block">
                        <div class="content-row">
                            <div class="content-col middle">
                                <div class="control-btns">
                                    <a href="#" class="control-btn">
                                        <span class="uil uil-setting"></span>
                                    </a>
                                </div>
                                <!-- <div class="label-wrap">
                                    <div class="label live">En direct</div>
                                </div> -->
                                <div class="title"><?= $election->getDesignation()?></div>
                                <div class="name-info">
                                    <div class="name">
                                        <span>ULPGL</span>
                                         <?= $election->getDescription()?>
                                    </div>
                                    <div class="date-wrap right">
                                        <div id="current-time" class="time">
                                            <?= date('H:i:s')?>
                                        </div>
                                        <div class="date"><?= "le ".date('d-m-Y')?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-col small">
                                <div class="title">Date de début du scrutin</div>
                                <div class="info">
                                    <div class="date-wrap">
                                        <div class="time"><?= $date->format('H:i:s')?></div>
                                        <div class="date"><?= "le ".$date->format('d-m-Y') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-col small">
                                <div class="title">Date de fin du scrutin</div>
                                <div class="info">
                                    <div class="date-wrap">
                                        <div class="time"><?=$dateFin->format('H:i:s')?></div>
                                        <div class="date"><?= "le ".$dateFin->format('d-m-Y') ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content-row">
                            <div class="content-col small">
                                <div class="control-btns">
                                    <a href="#" class="control-btn">
                                        <span class="uil uil-plus"></span>
                                    </a>
                                </div>
                                <div class="title">Nombre total des électeurs</div>
                                <div class="number"><?= $numberEtudiant['electeurs']?></div>
                            </div>
                            <div class="content-col small">
                                <div class="control-btns">
                                    <a href="#" class="control-btn">
                                        <span class="uil uil-plus"></span>
                                    </a>
                                </div>
                                <div class="title">Nombre total des postes</div>
                                <div class="number">1</div>
                            </div>
                            <div class="content-col small">
                                <div class="control-btns">
                                    <a href="#" class="control-btn">
                                        <span class="uil uil-plus"></span>
                                    </a>
                                </div>
                                <div class="title">Nombre total des candidats</div>
                                <div class="number"><?= $candidat?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>