<?php
$title = 'Ajouter Candidat(e)s - ivote';
$styles = ['../assets/css/admin.css','../assets/css/styles.css'];
$hrefFavcon = '../assets/img/favicon.jpg';
$scoutIcon = "https://unicons.iconscout.com/release/v4.0.0/css/line.css";
use App\Auth;
use App\connexion;
use App\security\candidatDejaDefinie;
use App\security\candidatNotFound;
use App\Table\electionTable;
use App\Table\etudiantTable;
use App\Table\personneTable;
use App\Table\posteTable;
use App\Table\votecandidatTable;

Auth::checkAuth();
$table = new personneTable(connexion::getPdo());
$admin = $table->findPerson((int)$_SESSION['auth']);
$electionTable = new electionTable(connexion::getPdo());
$id = (int)$params['id'];
$election = $electionTable->findElectionById($id);
$posteTable = new posteTable(connexion::getPdo());
$postes = $posteTable->getAllPost($id);
if(!empty($_POST)){

    try{
        $etudiantTable = new etudiantTable(connexion::getPdo());
        $matricule = $_POST['candidatMatricule'];
        $etudiantCandidat = $etudiantTable->findEtudiantByMatricule($matricule);
        // dd($etudiantCandidat);
        $etudiantRefCandidat = $_POST['liaisonCandidat'];
        // dd($_POST);
        $idPoste = $_POST['select'];
        $candidatTable = new votecandidatTable(connexion::getPdo());
        try{
            $candidatDefinie = $candidatTable->testRelation($etudiantCandidat->getMatricule(),$id);
        }catch(candidatDejaDefinie $e){
            http_response_code(301);
            $error = "ce candidat est deja definie pour cette election";
            header('Location: '.$router->url("formcreatecandidat",['id'=>$id])."?error=".$error);
            exit();
        }
        if($etudiantRefCandidat != ""){
            try{
                $candidatRef = $candidatTable->findCandidatsByMatricule($etudiantRefCandidat);
                if(isset($_FILES['image'])){
                    $file = $_FILES['image'];
                    $candidatTable->createCandidatWithImageRef($id,$etudiantCandidat->getMatricule(),$candidatRef->getMatricule(),$file);
                }else{
                    $candidatTable->createCandidatWithRef($id,$etudiantCandidat->getMatricule(),$candidatRef->getMatricule());
                }
                // $candidatTable->createCandidatWithRef($id,$etudiantCandidat->getMatricule(),$candidatRef->getMatricule());
                $posteFind = $posteTable->findById($idPoste);
                $idStatus =3;
                $candidatTable->updateStatusCandidat($etudiantCandidat->getIdPers(),$idStatus,$posteFind->getNom(),$id);
                http_response_code(200);
                header('Location: '.$router->url('createcandidat',['id'=>$id]));
                exit();
            }catch(candidatNotFound $e){
                $error = "le candidat principale que vous avez defini ne pas enregistrer";
                header('Location: '.$router->url("formcreatecandidat",['id'=>$id])."?error=".$error);
                exit();
            }
        }else{

            if(isset($_FILES['image'])){
                $file = $_FILES['image'];
                
                $candidatTable->createCandidatWithImage($id,$etudiantCandidat->getMatricule(),$file,true);
            }else{
                $candidatTable->createCandidat($id,$etudiantCandidat->getMatricule());
            }
          
            // $candidatTable->createCandidat($id,$etudiantCandidat->getMatricule());
           
            $posteFind = $posteTable->findById($idPoste);
            
            $idStatus =3;
            $candidatTable->updateStatusCandidat($etudiantCandidat->getIdPers(),$idStatus,$posteFind->getNom(),$id);
            http_response_code(200);
            header('Location: '.$router->url('createcandidat',['id'=>$id]));
            exit();
        }
    }catch(Exception $e){
        http_response_code(301);
        $error = "matricule pas encore enregistrer dans la base de donnee il ne peut etre candidat a une election";
        header('Location: '.$router->url("formcreatecandidat",['id'=>$id])."?error=".$error);
        exit();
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
            <?php if(isset($_GET['error'])):?>
                <div class="alert" style="color:red"><?= $_GET['error']?></div>
                <?php endif?>
            <div class="header">
                <div class="uil uil-bars mobile-nav-button"></div>
                <!-- For mobile nav-->
                <!-- Put name of post here is existe ex: Porte Parole (PP)-->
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
                <div class="nav-title">Nouveaux candidats</div>
                <div class="nav-btns">
                    <a href="<?= $router->url('createcandidat',['id'=>$id])?>" class="nav-btn button-1">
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
                                    <form id="form-setting" action="<?= $router->url('formcreatecandidat',['id'=>$id])?>" method="post"  enctype="multipart/form-data">
                                        <div>
                                            <div class="form-item">
                                                <div class="title">Image de profil du candidat</div>
                                                <div class="info">
                                                    <span class="dragBox" >
                                                        Cliquer ou glisser et déposer l'image ici
                                                      <input type="file" onChange="dragNdrop(event)"  ondragover="drag()" ondrop="drop()" id="uploadFile" name="image" />
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Position du candidat</div>
                                                <div class="info">
                                                    <select id="dropdown" name="select" class="form-control" required>
                                                        <option disabled="" selected="" value="">Selectionner les types de Candidats</option>
                                                        <?php foreach ($postes as $poste):?>
                                                        <option value="<?= $poste->getId()?>"><?= $poste->getNom()?></option>
                                                        <?php endforeach?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Numero matricule du candidat(e)s</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le numero matricule du candidat(e)s" name="candidatMatricule" value="" required>
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Numero du matricule candidat principal</div>
                                                <div class="info">
                                                    <input type="text" placeholder="Entre le numero matricule du candidat(e)s principale auquel ce candidat est liee (facultatif)" name="liaisonCandidat" value="">
                                                </div>
                                            </div>
                                            <div class="form-item">
                                                <div class="title">Manifeste du candidat</div>
                                                <div class="info">
                                                    <textarea id="candidate-info" placeholder="Election du porte parole des etudiant (PP)..." name="candidate-info" rows="8"></textarea>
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