<?php
$title = 'Liste électeurs-ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\security\forbiddenElection;
use App\Table\electionTable;
use App\Table\etudiantTable;
use App\Table\personneTable;
Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$id = (int)$params['id'];
$electionTable = new electionTable(connexion::getPdo());
$election = $electionTable->findElectionById($id);
$etudiantTable = new etudiantTable(connexion::getPdo());
$total = (int) $etudiantTable->numberEtudiant()['electeurs'];
$elementPerPage = 30;
$currentPage =isset($_GET['page']) ? (int)($_GET['page']) : 1 ;
if($currentPage <= 0){
    $currentPage =1;
}
$numberPage =(int) ceil($total/$elementPerPage);
if($currentPage > $numberPage){
    throw new forbiddenElection("cette page n'existe pas");
}
$offset = $elementPerPage *($currentPage-1) ;
$numberFinal = $elementPerPage*$currentPage;
$numberBegin = $numberFinal - $elementPerPage ;
$electeurs = $etudiantTable->findEtudiantWithLimit($elementPerPage,$offset);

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
                    <div class="nav-title">ÉLECTEURS</div>
                </div>
                <div class="content-nav-box candidates-btns">
                    <div class="nav-btns">
                        <a href="#" class="nav-btn button-1">
                            <span class="uil uil-export"></span>
                            Exporter électeurs
                        </a>
                    </div>
                    <div class="nav-btns">
                    <form action="<?= $router->url("uploadElecteur",['id'=>$id])?>" method="post" enctype="multipart/form-data">
                        <label for="file" class="nav-btn button-1 ">
                            <span class="uil uil-import"></span>
                            Importer  électeurs 
                            <input type="file" name="electeur" id="file">
                            <input type="submit" value="Importer" name="submit">
                        </label>
                    </form>
                    </div>
                    <div class="nav-btns">
                        <a href="<?= $router->url("createvoter",['id'=>$id])?>" class="nav-btn button-1">
                            <span class="uil uil-plus"></span>
                            Ajouter électeur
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
                         <div class="input-wrap">
                            <select id="dropdown" name="dropdown" class="form-control" required>
                                <option disabled="" selected="" value="">Nom filtré</option>
                                <option value="1">Filtre : Pas encore voté</option>
                                <option value="2">Filtre : A voté</option>
                            </select>
                        </div>
                        <div class="nav-btns">
                            <a href="all-voters.html" class="nav-btn button-1">
                                Réinitialiser
                            </a>
                        </div>
                    </div>
                    <div class="content-table-wrap">
                        <table class="position-table content-table">
                            <thead>
                                <tr>
                                    <th class="text-center">Numéro</th>
                                    <th>Nom </th>
                                    <th>Faculté</th>
                                    <th>Promotion</th>
                                    <th>Matricule</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($electeurs as $electeur):?>
                                <tr>
                                    <td class="text-center reduce-width">
                                       <?= ++$numberBegin?>
                                    </td>
                                    <td><?=$electeur->getNom()?> <?=$electeur->getPostNom()?> <?=$electeur->getPrenom()?> </td>
                                    <td><?= $electeur->getFaculte()?> </td>
                                    <td><?=$electeur->getPromotion()?></td>
                                    <td><?= $electeur->getMatricule()?></td>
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
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between my-4">
                        <?php if($currentPage > 1):?>
                            <a href="<?= $router->url("allvoters",['id'=>$id])."?page=".($currentPage-1)?>" class="btn btn-primary"> <button class="btn btn-primary">Page Precedente</button> </a>
                            <?php endif?>
                        <?php if($currentPage < $numberPage):?>
                        <a href="<?= $router->url("allvoters",['id'=>$id])."?page=".($currentPage+1)?>" class="btn btn-primary"> <button class = "btn btn-primary"> Page Suivante</button></a>
                        <?php endif?>
                    </div>
                </div>
            </div>
        </div>
    </div>