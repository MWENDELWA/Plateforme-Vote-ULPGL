<?php
use App\Auth;
use App\Table\personneTable;
use App\connexion;
use App\Table\posteTable;

$title = 'Poste -ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$id = (int)$params['id'];
if(!empty($_POST)){
  
    $nom = $_POST['nom'];
    $candidatMax = $_POST['max'];
    $candidatMin = $_POST['min'];
    $required = isset($_POST['isRequired'])?$_POST['isRequired']:"1";
    $siege = $_POST['siege'];
    $posteTable = new posteTable(connexion::getPdo());
    $posteTable->createPoste($nom,$candidatMax,$candidatMin,$siege,$required,$id);
    http_response_code(200);
    header('Location: '.$router->url('allposte',['id'=>$id]));
    exit();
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
                <!-- Put name of post here is existe ex: Porte Parole (PP)-->
                <div class="page-role"></div>
                <div class="right">
                    <span class="uil uil-user-circle"></span>
                    <div class="header-profile">
                        <div class="profile-name">
                            JOMO Kinyata
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-nav">
                <div class="nav-title">Nouvelle position</div>
                <div class="nav-btns">
                    <a href="all-poste.html" class="nav-btn button-1">
                        Toutes les positions
                    </a>
                </div>
            </div>
            <div class="content-inner">
                <div class="election-block">
                    <div class="content-row">
                        <div class="content-col large">
                            <div class="form-wrap">
                                <div class="form-inner">
                                    <form id="form-setting" action="<?= $router->url('createposte',['id'=>$id])?>" method="post">
                                        <div class="form-col">
                                            <div class="form-item">
                                                <div class="title">Nom</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le nom de la position" name="nom" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Nombre de sièges à pourvoir (Combien de personnes seront élues à ce poste ?)</div>
                                                <div class="info">
                                                    <input type="number" name="siege" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Le poste est requis ?</div>
                                                <div class="info choice">
                                                    <label for="is_required">
                                                        <input type="radio" name="isRequired" value="1">
                                                        Oui, affichez "Obligatoire".
                                                    </label>
                                                    <label for="is_required">
                                                        <input type="radio" name="isRequired" value="0">
                                                        Non, ne pas montrer "Obligatoire".
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-item column">
                                                <div class="item">
                                                    <div class="title">Nombre minimum de candidats pouvant être sélectionnés pour ce poste</div>
                                                    <div class="info">
                                                        <input type="number" placeholder="Minimum" name="min" value="" required>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="title">Nombre maximal de candidats pouvant être sélectionnés pour ce poste</div>
                                                    <div class="info">
                                                        <input type="number" placeholder="Maximum" name="max" value="" required>
                                                    </div>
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