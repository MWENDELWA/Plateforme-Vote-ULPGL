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
$election = $electionTable->findElectionById($id);
$total = (int) $etudiantTable->numberEtudiant()['electeurs'];
$facultes = ["TECHNOLOGIE","MEDECINE","THEOLOGIE","SANTE","ECONOMIE","DROIT"];
if(!empty($_POST)){
    $nom = $_POST['name'];
    $postName = $_POST['postname'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];
    $sexe = $sexe == "1"? "M" : "F";
    $faculte = $facultes[(int)$_POST['faculte']];
    $promotion = $_POST['promotion'];
    $matricule = $_POST['matricule'];
    $test = $etudiantTable->testMatricule($matricule);
    if($test == 0){
        $etudiantTable->createEtudiant($table,$nom,$postName,$prenom,$sexe,$faculte,$promotion,$matricule);
        http_response_code(200);
        header("Location: ".$router->url("allvoters",['id'=>$id])."?message=enregister avec succes");
        exit();
    }else{
        $error = "le matricule que vous avez specifier est dans la base de donnees";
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
                    <a href="<?= $router->url("allvoters",['id'=>$id])?>" class="nav-btn button-1">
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
                                <?php if(isset($error)):?>
                                <div class="alert-danger" style="color:red">
                                    <?= $error ?>
                                </div>
                                <?php endif?>
                                    <form id="form-setting" action="<?= $router->url("createvoter",['id'=>$id])?>" method="post">
                                        <div>
                                            <div class="form-item">
                                                <div class="title">Image de profil de l'électeur</div>
                                                <div class="candidate-profile-image">
                                                    <div class="info">
                                                        <span class="dragBox" >
                                                            
                                                          <input type="file" id="image-file" onChange="dragNdrop(event)"  ondragover="drag()" ondrop="drop()" id="uploadFile" />
                                                          <label for="image-file">Cliquer ou glisser et déposer l'image ici</label>
                                                        </span>
                                                    </div>
                                                    <div id="preview"></div>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                            <div class="title">Nom de l'électeur</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le nom de l'électeur" name="name" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                            <div class="title">Postnom de l'électeur</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le nom de l'électeur" name="postname" value="" >
                                                </div>
                                            </div>
                                            <div class="form-item">
                                            <div class="title">Prenom de l'électeur</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le nom de l'électeur" name="prenom" value="" >
                                                </div>
                                            </div>
                                            
                                            <div class="form-item">
                                                <div class="title">Sexe de l'électeur</div>
                                                <div class="info">
                                                    <select id="dropdown" name="sexe" class="form-control" required>
                                                        <option disabled="" selected="" value="">Selectionner le sexe de l'électeur</option>
                                                        <option value="1">Homme</option>
                                                        <option value="2">Femme</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Faculté de l'électeur</div>
                                                <div class="info">
                                                    <select id="dropdown" name="faculte" class="form-control" required>
                                                        <option disabled="" selected="" value="">Selectionner la faculté de l'électeur</option>
                                                        <option value="0">TECHNOLOGIE</option>
                                                        <option value="1">MEDECINE</option>
                                                        <option value="2">THEOLOGIE</option>
                                                        <option value="3">SANTE</option>
                                                        <option value="4">ECONOMIE</option>
                                                        <option value="5">DROIT</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Promotion</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre la promotion de l'électeur" name="promotion" value="" required>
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
</body>
</html>