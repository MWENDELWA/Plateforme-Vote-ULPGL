<?php
namespace App\Table;

use App\connexion;
use App\Model\Election;
use App\Model\Etudiant;
use App\security\forbiddenElection;
use PDO;

class electionTable extends Table{
    protected $table = 'election';
    protected $tableMapping = Election::class;
    public function findElectionByIp(string $ip): ?Election
    {
        $query = $this->pdo->prepare("SELECT election.idVote,election.designation,election.dateDebut,election.dateFin,election.etat,election.electionType,election.electionTriage FROM pointdevoteelection INNER JOIN pointdevote ON pointdevote.idPointVote = pointdevoteelection.idPointVote 
        INNER JOIN election ON election.idVote = pointdevoteelection.idVote WHERE election.etat='En cours' AND pointdevote.adresseIp =:ip");
        $query->execute(['ip'=>$ip]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        
        if($result == false){
            throw new forbiddenElection();
        }
        return $result;
    }
    public function findCandidats(Election $election,$parameter=""): array
    {
        
        if($election->getElectionTriage() == 0){
            $query = $this->pdo->prepare("SELECT DISTINCT etudiants.matricule FROM election INNER JOIN votecandidat ON votecandidat.idVote =:id INNER JOIN etudiants ON etudiants.matricule = votecandidat.matricule WHERE candidatRef IS NULL");
            $query->execute(['id'=>$election->getIdVote()]);
            $query->setFetchMode(PDO::FETCH_CLASS,Etudiant::class);
            $results =$query->fetchAll();
        }else if($election->getElectionTriage()==1){
            $query = $this->pdo->prepare("SELECT DISTINCT etudiants.matricule FROM election INNER JOIN votecandidat ON votecandidat.idVote =:id INNER JOIN etudiants ON etudiants.matricule = votecandidat.matricule WHERE candidatRef IS NULL AND etudiants.faculte=:faculte");
            $query->execute(['id'=>$election->getIdVote(),'faculte'=>$parameter]);
            $query->setFetchMode(PDO::FETCH_CLASS,Etudiant::class);
            $results =$query->fetchAll();
        }else if($election->getElectionTriage()==2){
            $query = $this->pdo->prepare("SELECT DISTINCT etudiants.matricule FROM election INNER JOIN votecandidat ON votecandidat.idVote =:id INNER JOIN etudiants ON etudiants.matricule = votecandidat.matricule WHERE candidatRef IS NULL AND etudiants.promotion=:promotion");
            $query->execute(['id'=>$election->getIdVote(),'promotion'=>$parameter]);
            $query->setFetchMode(PDO::FETCH_CLASS,Etudiant::class);
            $results =$query->fetchAll();
        }
      
        $etudiants =[];
        $etudiantTable = new etudiantTable(connexion::getPdo());
        for($i=0; $i < (int)count($results); $i++){
              $etudiants[$i] = $etudiantTable->findEtudiantByMatricule($results[$i]->getMatricule());
        }
        return $etudiants;
    }
    public function findAllCandidats(Election $election,$parameter=""): array
    {
            $query = $this->pdo->prepare("SELECT DISTINCT etudiants.matricule FROM election INNER JOIN votecandidat ON votecandidat.idVote =:id INNER JOIN etudiants ON etudiants.matricule = votecandidat.matricule WHERE candidatRef IS NULL");
            $query->execute(['id'=>$election->getIdVote()]);
            $query->setFetchMode(PDO::FETCH_CLASS,Etudiant::class);
            $results =$query->fetchAll();
        $etudiants =[];
        $etudiantTable = new etudiantTable(connexion::getPdo());
        for($i=0; $i < (int)count($results); $i++){
              $etudiants[$i] = $etudiantTable->findEtudiantByMatricule($results[$i]->getMatricule());
        }
        return $etudiants;
    }
    public function createElection($nom,$description,$dateDebut,$dateFin)
    {
        $dateDebut = $dateDebut->format('Y-m-d H:i:s');
        $dateFin = $dateFin->format('Y-m-d H:i:s');
        $etat = "En construction";
         $query = $this->pdo->prepare("INSERT INTO $this->table SET designation=:nom, dateDebut=:dateDebut, dateFin=:dateFin,etat=:etat,description=:description");
         $query->bindParam(":nom",$nom);
         $query->bindParam(":dateDebut",$dateDebut);
         $query->bindParam(":dateFin",$dateFin);
         $query->bindParam(":etat",$etat);
         $query->bindParam(":description",$description);
         $query->execute();
        //  $this->pdo->exec("INSERT INTO election SET designation ='{$nom}',dateDebut='{$dateDebut->format('Y-m-d H:i:s')}',dateFin='{$dateFin->format('Y-m-d H:i:s')}',etat='En construction',description='{$description}'");    
    }
    public function findAllElection()
    {
        $query= $this->pdo->prepare("SELECT * FROM election  ORDER BY idVote DESC");
        $query->execute();
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $results = $query->fetchAll();
         return $results;
    }
    public function findElectionById(int $id): ?Election
    {
        $query = $this->pdo->prepare("SELECT * FROM election WHERE election.idVote=:id");
        $query->execute(['id'=>$id]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new forbiddenElection();
        }
        return $result;
    }
    public function setEtat($id , $etat)
    {
        $query = $this->pdo->prepare("UPDATE $this->table SET etat=:etat WHERE idVote=:id");
        $query->bindParam(":etat",$etat);
        $query->bindParam(":id",$id);
        $query->execute();
    }
    public function updateElectionByName($designation,$description,$electionType,$typeTriageElection,$id)
    {
        $query = $this->pdo->prepare("UPDATE $this->table SET designation=:designation , description =:description , electionType=:electionType ,electionTriage =:electionTriage WHERE idVote=:id");
        $query->bindParam(":designation",$designation);
        $query->bindParam(":description",$description);
        $query->bindParam(":electionType",$electionType,PDO::PARAM_INT);
        $query->bindParam("electionTriage",$typeTriageElection);
        $query->bindParam(":id",$id,PDO::PARAM_INT);
        $query->execute();
        // $this->pdo->exec("UPDATE $this->table SET designation = '{$designation}' , description ='{$description}', electionType='{$electionType}' WHERE idVote = '{$id}'");
         
    }
    public function findlElectionByType($type){
        $query = $this->pdo->prepare("SELECT * FROM $this->table WHERE electionType=:type ORDER BY idVote DESC");
        $query->bindParam(":type",$type);
        $query->execute();
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetchAll();
        return $result;
    }
    public function combinerElection($idPrincipale,$idSecondaireElection)
    {
          $query =$this->pdo->prepare("INSERT INTO combinaisonelection SET 	idElectionPrimaire=:idPrimaire ,idElectionSecondaire=:electionSecondaire");
          $query->bindParam(":idPrimaire",$idPrincipale);
          $query->bindParam(":electionSecondaire",$idSecondaireElection);
          $query->execute();

    }
    public function testCombinaisonElection(int $idElectionPrimaire, int $idElectionSecondaire)
    {
        $query = $this->pdo->prepare("SELECT COUNT(id) as found FROM combinaisonelection WHERE idElectionPrimaire=:idPrimaire AND idElectionSecondaire=:electionSecondaire");
        $query->execute(['idPrimaire'=>$idElectionPrimaire,'electionSecondaire'=>$idElectionSecondaire]);
        $query->setFetchMode(PDO::FETCH_ASSOC);
        $result = $query->fetch();

        return $result;
    }
    public function updateCombinedElections($idElectionSecondaire,$dateDebut,$dateFin,$status)
    {
      
        $query = $this->pdo->prepare("UPDATE $this->table SET  dateDebut=:dateDebut, dateFin=:dateFin,etat=:etat WHERE idVote=:id");
        $query->bindParam(":dateDebut",$dateDebut);
        $query->bindParam(":dateFin",$dateFin);
        $query->bindParam(':id',$idElectionSecondaire);
        $query->bindParam(':etat',$status);
        $query->execute();
    }
    public function findAllElectionAssociateWith($idPrimaryElection)
    {
        $query = $this->pdo->prepare("SELECT * FROM election INNER JOIN combinaisonelection ON combinaisonelection.idElectionSecondaire = election.idVote WHERE combinaisonelection.idElectionPrimaire =:id");
        $query->execute(['id'=>$idPrimaryElection]);
        $query->setFetchMode(PDO::FETCH_CLASS,$this->tableMapping);
        $results =$query->fetchAll();
        return $results;
    }
}