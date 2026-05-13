    <?php

use App\Auth;
use App\connexion;
use App\Table\userTable;
 $title = "Connexion - ivote";
    if(!empty($_POST)){
        $errors = "l'identifiant ou mot de passe incorect" ;
        if(!empty($_POST['username']) && !empty($_POST['password'])){
            $table = new userTable(connexion::getPdo());
            try{
                $u = $table->findByUsename($_POST['username']);
                if(password_verify($_POST['password'],$u->getPassword())==true){
                      session_start();
                      $_SESSION['auth'] = $u->getIdPers();
                      header("Location: ".$router->url('adminhome'));
                      exit();
                }
                
            }catch(Exception $e){
            }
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
                <div class="author-tab">
                    <ul class="tab-header">
                        <li class="header-item active"> <a href="#">Se connecter</a></li>
                        <li class="header-item"> <a href=<?=$router->url('signUpAdmin')?>>S'enregistrer</a></li>
                    </ul>
                    <div style="color:red;">
                    <?php
                    if(isset($errors)){
                         echo ($errors);
                    }?>
                  </div>
                    <div class="tab-body">
                        <form action="<?= $router->url("homeAdmin")?>" method="post">
                            <fieldset class="input-wrap">
                                <input type="text" placeholder="E-MAIL" name="username" value="">
                            </fieldset>
                            <fieldset class="input-wrap">
                                <input type="password" placeholder=" MOT DE PASSE" name="password">
                            </fieldset>
                            <fieldset class="input-wrap button">
                                <input type="submit" id="submit-btn" value="SE CONNECTER">
                            </fieldset>
                            <fieldset class="forgot-password">
                                <a href="#">Mot de pass oublié?</a>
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
