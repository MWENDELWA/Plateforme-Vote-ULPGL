<?php 
namespace App\Table;

use App\connexion;
use App\Model\Election;
use App\Model\Etudiant;
use App\Model\Personne;
use PDO;
use Stringable;

class etudiantTable extends Table{
    protected $table = "etudiants";
    protected $tableMapping = Etudiant::class;
    public function findEtudiantByMatricule(int $matricule): ?Etudiant
    {
        $query = $this->pdo->prepare("SELECT * FROM personnes  INNER JOIN etudiants ON 
        personnes.idPers = etudiants.idPers WHERE etudiants.matricule = :matricule");
        $query->execute(['matricule'=>$matricule]);
        $query->setFetchMode(\PDO::FETCH_CLASS ,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new \Exception();
        }
        $result->setNom($result->nom);
        $result->setPostNom($result->postNom);
        $result->setPrenom($result->prenom);
        $result->setTelephone($result->telephone);
        $result->setEmail($result->email);
        $result->setIcone($result->icone);
        $result->setSexe($result->sexe);
        
        return $result;
    }
    public function findCommentEtudiant(int $matricule):?string
    {
        $query = $this->pdo->prepare("SELECT statuspersonne.commentaire FROM statuspersonne INNER JOIN etudiants ON statuspersonne.idPers = etudiants.idPers WHERE etudiants.matricule =:matricule");
        $query->execute(['matricule'=>$matricule]);
        $query->setFetchMode(PDO::FETCH_OBJ);
        $result = $query->fetch();
        return $result->commentaire;
    }
    public function findSuppleants(Election $election,int $matricule): ?array
    {
        $query = $this->pdo->prepare("SELECT DISTINCT etudiants.matricule FROM election INNER JOIN votecandidat ON votecandidat.idVote =:id INNER JOIN etudiants ON etudiants.matricule = votecandidat.matricule WHERE candidatRef =:matricule");
        $query->execute(['id'=>$election->getIdVote(),'matricule'=>$matricule]);
        $query->setFetchMode(PDO::FETCH_CLASS,Etudiant::class);
        $results =$query->fetchAll();
      
        $etudiants =[];
        $etudiantTable = new etudiantTable(connexion::getPdo());
        for($i=0; $i < (int)count($results); $i++){
              $etudiants[$i] = $etudiantTable->findEtudiantByMatricule($results[$i]->getMatricule());
        }
        return $etudiants;
    }
    public function numberEtudiant()
    {
        $query= $this->pdo->prepare("SELECT COUNT(matricule) AS electeurs FROM etudiants");
        $query->execute();
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $result =  $query->fetch();
        return $result;
    }
    public function findEtudiantWithLimit($limit,$offset)
    {
       
        $query = $this->pdo->prepare("SELECT * FROM etudiants INNER JOIN personnes WHERE etudiants.idPers = personnes.idPers ORDER BY personnes.nom ASC LIMIT $limit OFFSET $offset");
        $query->execute();
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $results = $query->fetchAll();
        $etudiants =[];
        $etudiantTable = new etudiantTable(connexion::getPdo());
        for($i=0; $i < (int)count($results); $i++){
              $etudiants[$i] = $etudiantTable->findEtudiantByMatricule($results[$i]->getMatricule());
        }
        return $etudiants;
      
    }
}