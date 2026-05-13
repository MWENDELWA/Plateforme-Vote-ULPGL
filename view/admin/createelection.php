<?php
$title = 'Créer élection - ivote';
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
     if(!empty($_POST)){
        $nom = htmlentities($_POST['nom']); 
        $description =htmlentities($_POST['description']);
        $dateDebut =htmlentities($_POST['dateDebut']);
        $dateFin  =htmlentities($_POST['dateFin']);
        $dateDebut = new DateTimeImmutable($dateDebut);
        $dateFin = new DateTimeImmutable($dateFin);
        if(strtotime($dateDebut->format('Y-m-d H:i:s')) < strtotime($dateFin->format('Y-m-d H:i:s'))){
            $election = new electionTable(connexion::getPdo());
            $election->createElection($nom,$description,$dateDebut,$dateFin);
            http_response_code(200);
            header('Location: '.$router->url('electionoverview'));
            exit();
        }else{
            $error = "vous avez mal specifier votre date";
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
                <div class="page-role">Constructeur d'élections</div>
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
                <div class="nav-title">AJOUTER UNE ÉLECTION</div>
                <div></div>
            </div>
            <div class="content-inner">
                <div class="election-block">
                    <div class="content-row">
                        <div class="content-col large">
                            <div class="form-wrap">
                                <div class="form-inner">
                                    <form id="form-setting" action="<?= $router->url('adminCreateElection')?>" method="post">
                                       <?php if(isset($error)):?>
                                        <div style="color:red">
                                            <p><?= $error ?></p>
                                        </div>
                                       <?php endif ?>
                                        <div class="form-item">
                                            <div class="title">Titre</div>
                                            <div class="info">
                                                <input type="text" placeholder="ex, Porte parole des étudiants" name="nom" value="" required>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <div class="title">Décrivez brièvement votre élection</div>
                                            <div class="info">
                                                <textarea id="election_description" name="description" rows="7"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <div class="title">Date de démarrage</div>
                                            <div class="info">
                                                <input type="datetime-local" name="dateDebut" value="" required>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <div class="title">Date d'achèvement</div>
                                            <div class="info">
                                                <input type="datetime-local" name="dateFin" value="" required>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <button type="submit" class="button save-form">
                                                <span class="uil uil-check"></span>
                                                Créer l'élection
                                            </button>
                                            <button class="button">
                                                <a href="<?= $router->url('adminCreateElection')?>">Annuler</a>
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
