<?php
$title = 'Creer Candidat';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\Table\electionTable;
use App\Table\etudiantTable;
use App\Table\personneTable;
use App\Table\posteTable;

Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
$posteTable = new posteTable(connexion::getPdo());
$postes = $posteTable->getAllPost($id);
$candidats = $electionTable->findAllCandidats($election);
$tableEtudiant = new etudiantTable(connexion::getPdo());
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
            <div class="content-nav content-nav-candidates">
                <div class="content-nav-box ">
                    <div class="nav-title">Candidat(e)s</div>
                    <div class="filter-title">
                        pour le poste
                    </div>
                    <div class="filter-block">
                        <div class="info">
                            <select id="dropdown" name="dropdown" class="form-control" required>
                                <option disabled="" selected="" value="">Selectionner les types de Candidats</option>
                                <?php foreach ($postes as $poste):?>
                                <option value="<?= $poste->getId()?>"><?= $poste->getNom()?></option>
                                <?php endforeach?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="content-nav-box candidates-btns">
                    <div class="nav-btns">
                        <a href="create-poste.html" class="nav-btn button-1">
                            <span class="uil uil-import"></span>
                            Importer Candidat(e)
                        </a>
                    </div>
                    <div class="nav-btns">
                        <a href="<?= $router->url("formcreatecandidat",['id'=>$id])?>" class="nav-btn button-1">
                            <span class="uil uil-plus"></span>
                            Ajouter Candidat(e)
                        </a>
                    </div>
                </div>
            </div>
            <div class="content-inner">
                <div class="voter-block">
                    <div class="voters-search">
                        <form action="#">
                            <div class="input-wrap">
                                <input type="text" placeholder="Nom de la personne recherchée" name="search">
                            </div>
                        </form>
                    </div>
                    <div class="content-table-wrap">
                        <table class="position-table content-table">
                            <thead>
                                <tr>
                                    <th class="active-node-hand text-center">Photo</th>
                                    <th>Nom </th>
                                    <th>Poste</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php foreach($candidats as $candidat):?>
                                    <td class="text-center reduce-width">
                                        <div class="candidate-img">
                                            <img src="<?= $candidat->getIcone()?>" alt="candidate-img" width="100">
                                        </div>
                                    </td>
                                    <td><?= $candidat->getNom()?> <?=$candidat->getPostNom()?> <?= $candidat->getPrenom()?></td>
                                    <td><?=  $tableEtudiant->findCommentEtudiant($candidat->getMatricule(),$election->getIdVote())?></td>
                                    <td class="position-action-btns action-btns">
                                        <div class="dropdown-btns">
                                            <div class="dropdown-btn">
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                            </div>
                                 <?php if(!empty($suppleants = $tableEtudiant->findSuppleants($election,$candidat->getMatricule()))):?>
                                    <?php foreach($suppleants as $suppleant):?>
                                        <tr>
                                        <td class="text-center reduce-width">
                                        <div class="candidate-img">
                                            <img src="<?= $suppleant->getIcone()?>" alt="candidate-img" width="100">
                                        </div>
                                    </td>
                                    <td><?= $suppleant->getNom()?> <?=$suppleant->getPostNom()?> <?= $suppleant->getPrenom()?></td>
                                    <td><?=  $tableEtudiant->findCommentEtudiant($suppleant->getMatricule(),$election->getIdVote())?></td>
                                    <td class="position-action-btns action-btns">
                                        <div class="dropdown-btns">
                                            <div class="dropdown-btn">
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                                <div class="circle"></div>
                                            </div>
                                            </tr>
                                        <?php endforeach ?>
                                <?php endif?>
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
                            </tbody>
                        </table>
                    </div>
                    <!-- <div class="pagination-wrap">
                        <div class="pagination-text">
                            2 Candidat(e)s
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>