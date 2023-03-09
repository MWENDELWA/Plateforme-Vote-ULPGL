<?php
namespace App\Table;

use App\Model\votecandidat;
use App\security\candidatDejaDefinie;
use App\security\candidatNotFound;
use PDO;

class votecandidatTable extends Table{
    protected $table = "votecandidat";
    protected $tableMapping = votecandidat::class;
    public function findCandidatsByMatricule($matricule)
    {
        $query=$this->pdo->prepare("SELECT * FROM $this->table WHERE matricule=:matricule");
        $query->execute(['matricule'=>$matricule]);
        $query->setFetchMode(\PDO::FETCH_CLASS,$this->tableMapping);
        $result = $query->fetch();
        if($result == false){
            throw new candidatNotFound();
        }
        return $result;
    }
    public function createCandidat($idVote, $matricule)
    {
        $query = $this->pdo->prepare("INSERT INTO $this->table SET idvote=:id, matricule=:matricule");
        $query->bindParam(":id",$idVote);
        $query->bindParam(":matricule",$matricule);
        $query->execute();
    }
    public function createCandidatWithRef($idVote,$matricule,$matriculeRef)
    {
        $query = $this->pdo->prepare("INSERT INTO $this->table SET idVote=:id, matricule=:matricule, candidatRef=:ref");
        $query->bindParam(":id",$idVote);
        $query->bindParam(":matricule",$matricule);
        $query->bindParam(":ref",$matriculeRef);
       
        $query->execute();
    }
    public function testRelation($matricule,$idVote):int
    {
        $query=$this->pdo->prepare("SELECT COUNT(idVote) AS relation FROM $this->table WHERE idVote=:id AND matricule=:matricule");
        $query->execute(['id'=>$idVote,'matricule'=>$matricule]);
        $query->setFetchMode(PDO::FETCH_OBJ);
        $result = $query->fetch();
        if((int)$result->relation > 0){
             throw new candidatDejaDefinie();
        }
        return $result->relation;

    }
    public function updateStatusCandidat($idPers, $status,$nomPoste)
    {
        
        $query = $this->pdo->prepare("INSERT INTO statuspersonne SET idPers=:id, idStatus=:stat, commentaire=:com");
        $query->bindParam(":id",$idPers);
        $query->bindParam(":stat",$status);
        $query->bindParam(":com",$nomPoste);
        $query->execute();

    }
}  
?>