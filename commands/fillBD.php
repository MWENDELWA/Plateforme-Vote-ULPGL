<?php

use App\connexion;
require dirname(__DIR__).'/vendor/autoload.php';
$faker = Faker\Factory::create('fr_FR');
$pdo = connexion::getPdo();
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE personnes');
$pdo->exec('TRUNCATE TABLE administrateurs');
$pdo->exec('TRUNCATE TABLE etudiants');
$pdo->exec('TRUNCATE TABLE status');
$pdo->exec('TRUNCATE TABLE election');
$pdo->exec('TRUNCATE TABLE pointdevote');
$pdo->exec('TRUNCATE TABLE statuspersonne');
$pdo->exec('TRUNCATE TABLE PointDeVoteElection');
$pdo->exec('TRUNCATE TABLE TemoinsPointVoteElection');
$pdo->exec('TRUNCATE TABLE VoteExprime');
$pdo->exec('TRUNCATE TABLE VoteCandidat');
$pdo->exec('TRUNCATE TABLE VoteCandidat');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
for($i=0 ; $i < 100; $i++){
    //ajout des elements dans la table personne
    $pdo->exec("INSERT INTO personnes SET nom='{$faker->name}', postNom='{$faker->lastName}', prenom = '{$faker->firstName}',telephone = '{$faker->mobileNumber}',"."sexe ='". $faker->randomElement($tab = array('M','F'))."',"."email='{$faker->freeEmail}'" );
    //ajout des etudiants dans la table etudiants
    $faculte = $faker->randomElement(array('FSTA','FMED','DROIT','THEOLOGIE','SANTE'));
    if($faculte == 'FSTA'){
        $promotion=  $faker->randomElement(array('G0','G1','G2','G3','TECH1','TECH2'));
        if(in_array($promotion,array('G0','G1','G2'))){
            $filiaire = 'Science de ingenieur Tronc-Commun';
        }else{
            $filiaire = $faker->randomElement(array('Genie electrique et informatique','genie civil'));
        }
    }else if($faculte == 'FMED'){
        $promotion=  $faker->randomElement(array('G1','G2','G3','DOC1','DOC2','DOC3','DOC4'));
        $filiaire = 'Gynecoloque';
    }else{
        $promotion=  $faker->randomElement(array('G1','G2','G3','L1','L2'));
        $filiaire = 'Science Sociales';
    }
    $pdo->exec("INSERT INTO etudiants SET idPers = '{$pdo->lastInsertId()}',matricule='{$faker->unique()->numberBetween(1000,1999)}',faculte='{$faculte}',promotion='{$promotion}',filiaire='{$filiaire}'");
}
/**
 * if you want set an admin in the database copy the code bellow 
 * ads add your information according to the code
 * pay attention don't add any variable , those define in the code are sufficent to add a new admin

 */
$id = $pdo->lastInsertId();
$pdo->exec("INSERT INTO personnes SET nom='mumbere', postNom='mwenderwa', prenom = 'gloire',telephone = '+243999187195', sexe ='M',email='g.mumberegloire@gmail.com'");
$id = $pdo->lastInsertId();
$password = password_hash("admin",PASSWORD_BCRYPT);
$pdo->exec("INSERT INTO administrateurs SET idPers='{$id}' , password='{$password}'");

/**
 * ajput des status des personnes dans la base de donnee 
 * une personne peut etre candidat d'ou le statut candidant , on peut etre temoin ou admin 
 *
 */
$pdo->exec("INSERT INTO status SET nomStatus = 'admin'");
$pdo->exec("INSERT INTO status SET nomStatus = 'temoin'");
$pdo->exec("INSERT INTO status SET nomStatus = 'candidat'");