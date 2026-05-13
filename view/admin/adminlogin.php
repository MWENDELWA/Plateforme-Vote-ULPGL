    <?php

use App\Auth;
use App\connexion;
use App\Table\personneTable;
use App\Table\userTable;

    $title = "AdminHome - ivote";
    Auth::checkAuth();
     $table = new personneTable(connexion::getPdo());
     $u = $table->findPerson((int)$_SESSION['auth']);
    ?>
    <div class="container">
        <header>
            <nav>
                   <ul>
                    <li><a href="<?= $router->url('adminLogout')?>">Se deconnecter</a></li>
                   </ul>
            </nav>
        </header>
        <main>
            <h1 style="text-align: center; font-size: 48px;" >Bienvenu! <?= $u->getNom() ?>' admin</h1>

        </main>
    </div>
