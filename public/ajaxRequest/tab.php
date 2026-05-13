<?php
use App\Auth;

use App\Table\etudiantTable;
use App\connexion;
use App\Table\electionTable;
require "../../src/Auth.php";
require '../../vendor/autoload.php';
Auth::startSession();
if(Auth::checkVoteAuthAjax() == false){
    http_response_code(301);
    header('Location:/');
    exit();  
}
require '../../src/Table/electionTable.php';
require '../../src/Table/etudiantTable.php';

if(isset($_POST['matricule'])){
    $matricule = (int)$_POST['matricule'];
    $tableEtudiant = new etudiantTable(connexion::getPdo());
    $tableElection = new electionTable(connexion::getPdo());
    $election = $tableElection->findElectionByIp($_SERVER['REMOTE_ADDR']);
    $candidat = $tableEtudiant->findEtudiantByMatricule($matricule);
    $suppleants = $tableEtudiant->findSuppleants($election,$candidat->getMatricule());
}
?>
<?php if(isset($candidat)):?>
    <div class="candidate">
        <div class="candidate-img">
            <img src="<?= $candidat->getIcone()?>" alt="candidate-img" width="150">
        </div>
        <p class="candidate-name"><?= $candidat->getNom()?> <?= $candidat->getPostNom()?> <?= $candidat->getPrenom()?></p>
   </div>
   <?php if(!empty($suppleants)):?>
    <?php foreach($suppleants as $suppleant):?>
        <div class="candidate">
        <div class="candidate-img">
            <img src="<?= $candidat->getIcone()?>" alt="candidate-img" width="150">
        </div>
            <p class="candidate-name"><?= $suppleant->getNom()?> <?= $suppleant->getPostNom()?> <?= $suppleant->getPrenom()?></p>
    
        </div>
        <?php endforeach ?>
    <?php endif?>

<?php endif ?>
