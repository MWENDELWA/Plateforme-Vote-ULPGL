<?php

use App\connexion;
use App\security\machineDontAllow;
use App\Table\tablePointVote;
use App\Auth;
$title = "Connexion votant - ivote" ;
if(!(empty($_GET))){
    if(isset($_GET['error'])){
        $error = $_GET['error'];
    }if(isset($_GET['message']) && isset($_GET['success'])){
        $message = $_GET['message'];
        $success = $_GET['success'];
    }
}
if(!empty($_POST)){
    try{
        $tablePointVote = new tablePointVote(connexion::getPdo());
        $statusPointDeVote =  $tablePointVote->getStatusPointVote($_SERVER['REMOTE_ADDR']);
        
        if($statusPointDeVote == 1){
            if(isset($_POST['matricule'])){
                $matricule = (int)htmlentities($_POST['matricule']);
                if(is_integer($matricule) && $matricule != 0){
                      Auth::startSession();
                      $_SESSION['matricule'] = $matricule;
                     header('Location:'.$router->url("userinfo"));
                     exit();
                }
            }
        }else if($statusPointDeVote == 2){
            
            if(isset($_POST['matricule'])){
                $matricule = (int)htmlentities($_POST['matricule']);
                if(is_integer($matricule) && $matricule != 0){
                      Auth::startSession();
                      $_SESSION['authVote'] = $matricule;
                     header('Location:'.$router->url("userVote"));
                     exit();
                }
            }
            
        }else{
            header('Location'.$router->url('home'));
            exit();
        }
    }catch(machineDontAllow $e){
         header('Location: /intru'.'?error=vous ne pouvez pas acceder a cette page');
         exit();
    }
}
?>
    <div class="author-wrap">
        <div class="author-inner">
            <div class="logo-block">
                <a href="#">
                    <img src="./assets/img/app-logo.png" alt="App logo">
                </a>
            </div>
            <div class="content-block">
                <?php if (isset($error)):?>
                <div style="color:red;">
                    <?php echo ($error);?>
                  </div>
                  <?php endif ?>
                  <?php if(isset($success) && $success == '1'):?>
                    <div style="color:green;">
                    <?= $message ?>
                </div>
                 <?php endif?>
                 <?php if(isset($success) && $success == '0'):?>
                    <div style="color:red;">
                    <?= $message ?>
                </div>
                 <?php endif?>
                <div class="author-tab">
                    <ul class="tab-header">
                        <li class="header-item active">Se connecter/<span>Urne</span></li>
                    </ul>
                    <div class="tab-body">
                        <form action=<?= $router->url('home')?> method="post">
                            <fieldset class="input-wrap">
                                <input type="text" placeholder="MATRICULE" name="matricule" value="">
                            </fieldset>
                            <fieldset class="input-wrap button">
                                <input type="submit" id="submit-btn" value="SE CONNECTER">
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
            <div class="footer-block">
                <p class="copy-right">Ivote-ulpgl &#169; 2023 Tout droit réserver</p>
            </div>
        </div>
        <div class="app-img-block">
            <div class="img-content">
                <div class="app-info">
                    <div class="app-title">
                        <h1>Plateforme de vote sûre et sécurisée</h1>
                    </div>
                    <div class="app-text">
                        <p>Créer et organiser vos élection en toute sécurité. Vos électeurs peuvent voter en ligne  simplement et avec sécurité.</p>
                    </div>
                </div>
                <div class="app-image">
                    <img src="./assets/img/app-img.png" alt="App prototype presantation image">
                </div>
            </div>
        </div>
    </div>
